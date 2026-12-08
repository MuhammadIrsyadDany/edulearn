<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ElearningPlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_based_access_separates_admin_and_student(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->get('/admin/courses')->assertRedirect('/login');

        $this->actingAs($student)
            ->get('/admin/courses')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/courses')
            ->assertOk();

        $this->actingAs($student)
            ->get('/courses')
            ->assertOk();

        // Demo login endpoint is disabled outside local environment
        auth()->logout();
        $this->post('/demo-login/admin')->assertNotFound();
    }

    public function test_admin_can_create_update_and_delete_course_and_student_only_sees_published(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($admin)->post('/admin/courses', [
            'title' => 'Laravel Fundamentals',
            'description' => 'Belajar dasar Laravel',
            'status' => Course::STATUS_DRAFT,
            'category' => 'Backend',
            'instructor_name' => 'Hasna Nabila',
            'cover_theme' => 'indigo',
        ])->assertRedirect();

        $course = Course::firstOrFail();

        // Draft course is hidden from student
        $this->actingAs($student)->get('/courses')->assertDontSee('Laravel Fundamentals');
        $this->actingAs($student)->get("/courses/{$course->id}")->assertNotFound();

        // Publish course
        $this->actingAs($admin)->put("/admin/courses/{$course->id}", [
            'title' => 'Laravel Fundamentals Updated',
            'description' => 'Belajar dasar Laravel lengkap',
            'status' => Course::STATUS_PUBLISHED,
            'category' => 'Backend',
            'instructor_name' => 'Hasna Nabila',
            'cover_theme' => 'coral',
        ])->assertRedirect();

        $this->actingAs($student)->get('/courses')->assertSee('Laravel Fundamentals Updated');
        $this->actingAs($student)->get("/courses/{$course->id}")->assertOk();

        // Delete course
        $this->actingAs($admin)->delete("/admin/courses/{$course->id}")->assertRedirect('/admin/courses');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_admin_can_add_reorder_and_upload_video_to_lesson(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $course = Course::create([
            'title' => 'Video Course',
            'description' => 'Course with lessons',
            'status' => Course::STATUS_PUBLISHED,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->post("/admin/courses/{$course->id}/lessons", [
            'title' => 'Lesson First',
            'duration_minutes' => 10,
        ])->assertRedirect();

        $this->actingAs($admin)->post("/admin/courses/{$course->id}/lessons", [
            'title' => 'Lesson Second',
            'duration_minutes' => 15,
        ])->assertRedirect();

        $lessons = $course->lessons()->orderBy('sort_order')->get();
        $this->assertCount(2, $lessons);
        $this->assertEquals('Lesson First', $lessons[0]->title);

        // Move second lesson up
        $this->actingAs($admin)->post("/admin/courses/{$course->id}/lessons/reorder", [
            'lesson_id' => $lessons[1]->id,
            'direction' => 'up',
        ])->assertRedirect();

        $reordered = $course->lessons()->orderBy('sort_order')->get();
        $this->assertEquals('Lesson Second', $reordered[0]->title);

        // Invalid video upload marks lesson as failed
        $badFile = UploadedFile::fake()->create('notes.txt', 10, 'text/plain');
        $this->actingAs($admin)
            ->postJson("/admin/courses/{$course->id}/lessons/{$reordered[0]->id}/video", [
                'video' => $badFile,
            ])
            ->assertStatus(422)
            ->assertJsonPath('video_status', Lesson::VIDEO_FAILED);

        // Valid video upload stores in private local disk and marks ready
        $mp4 = UploadedFile::fake()->create('intro.mp4', 500, 'video/mp4');
        $this->actingAs($admin)
            ->postJson("/admin/courses/{$course->id}/lessons/{$reordered[0]->id}/video", [
                'video' => $mp4,
            ])
            ->assertOk()
            ->assertJsonPath('video_status', Lesson::VIDEO_READY);

        $reordered[0]->refresh();
        Storage::disk('local')->assertExists($reordered[0]->video_path);

        // Invalid upload on an already-ready lesson must preserve existing ready video
        $this->actingAs($admin)
            ->postJson("/admin/courses/{$course->id}/lessons/{$reordered[0]->id}/video", [
                'video' => $badFile,
            ])
            ->assertStatus(422)
            ->assertJsonPath('video_status', Lesson::VIDEO_READY);

        $reordered[0]->refresh();
        $this->assertEquals(Lesson::VIDEO_READY, $reordered[0]->video_status);
        Storage::disk('local')->assertExists($reordered[0]->video_path);
    }

    public function test_video_streaming_enforces_authorization_and_supports_byte_ranges(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        Storage::disk('local')->put('videos/test.mp4', str_repeat('A', 1024));

        $draftCourse = Course::create([
            'title' => 'Draft Course',
            'description' => 'Draft',
            'status' => Course::STATUS_DRAFT,
            'created_by' => $admin->id,
        ]);

        $draftLesson = Lesson::create([
            'course_id' => $draftCourse->id,
            'title' => 'Secret Lesson',
            'sort_order' => 1,
            'video_path' => 'videos/test.mp4',
            'video_mime' => 'video/mp4',
            'video_size' => 1024,
            'video_status' => Lesson::VIDEO_READY,
        ]);

        // Student cannot stream draft course video
        $this->actingAs($student)
            ->get("/lessons/{$draftLesson->id}/video")
            ->assertForbidden();

        // Publish course -> student can stream with 206 Partial Content
        $draftCourse->update(['status' => Course::STATUS_PUBLISHED]);

        $response = $this->actingAs($student)
            ->withHeaders(['Range' => 'bytes=0-99'])
            ->get("/lessons/{$draftLesson->id}/video");

        $response->assertStatus(206);
        $response->assertHeader('Content-Range', 'bytes 0-99/1024');
    }
}
