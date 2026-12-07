<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $courses = Course::query()
            ->withCount('lessons')
            ->with(['lessons' => fn ($q) => $q->select('id', 'course_id', 'duration_minutes', 'video_status')])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, [Course::STATUS_DRAFT, Course::STATUS_PUBLISHED], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        $stats = [
            'total_courses' => Course::count(),
            'published_courses' => Course::where('status', Course::STATUS_PUBLISHED)->count(),
            'total_lessons' => Lesson::count(),
            'ready_videos' => Lesson::where('video_status', Lesson::VIDEO_READY)->count(),
        ];

        return view('admin.courses.index', compact('courses', 'search', 'status', 'stats'));
    }

    public function create(): View
    {
        $themes = Course::COVER_THEMES;

        return view('admin.courses.create', compact('themes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCourse($request);

        $course = Course::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('success', 'Course berhasil dibuat. Silakan tambahkan lesson dan unggah video materi.');
    }

    public function show(Course $course): View
    {
        $course->load('lessons');

        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        $themes = Course::COVER_THEMES;

        return view('admin.courses.edit', compact('course', 'themes'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $this->validateCourse($request);

        $course->update($validated);

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('success', 'Informasi course berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        foreach ($course->lessons as $lesson) {
            $this->deleteLessonVideoIfUnused($lesson);
        }

        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course beserta seluruh lesson berhasil dihapus.');
    }

    private function validateCourse(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['required', Rule::in([Course::STATUS_DRAFT, Course::STATUS_PUBLISHED])],
            'category' => ['required', 'string', 'max:100'],
            'instructor_name' => ['required', 'string', 'max:120'],
            'instructor_handle' => ['nullable', 'string', 'max:80'],
            'cover_theme' => ['required', Rule::in(array_keys(Course::COVER_THEMES))],
        ]);
    }

    private function deleteLessonVideoIfUnused(Lesson $lesson): void
    {
        if (! $lesson->video_path) {
            return;
        }

        $shared = Lesson::where('video_path', $lesson->video_path)
            ->where('id', '!=', $lesson->id)
            ->exists();

        if (! $shared && Storage::disk('local')->exists($lesson->video_path)) {
            Storage::disk('local')->delete($lesson->video_path);
        }
    }
}
