<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;

class LessonController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
        ]);

        $nextOrder = ((int) $course->lessons()->max('sort_order')) + 1;

        $course->lessons()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'sort_order' => $nextOrder,
            'video_status' => Lesson::VIDEO_PENDING,
        ]);

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('success', 'Lesson baru berhasil ditambahkan.');
    }

    public function update(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->ensureBelongsToCourse($course, $lesson);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
        ]);

        $lesson->update($validated);

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('success', 'Lesson berhasil diperbarui.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        $this->ensureBelongsToCourse($course, $lesson);

        if ($lesson->video_path) {
            $shared = Lesson::where('video_path', $lesson->video_path)
                ->where('id', '!=', $lesson->id)
                ->exists();

            if (! $shared && Storage::disk('local')->exists($lesson->video_path)) {
                Storage::disk('local')->delete($lesson->video_path);
            }
        }

        $lesson->delete();

        // Re-sequence remaining lessons cleanly
        $remaining = $course->lessons()->orderBy('sort_order')->orderBy('id')->get();
        foreach ($remaining as $index => $item) {
            $item->update(['sort_order' => $index + 1]);
        }

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('success', 'Lesson berhasil dihapus.');
    }

    public function reorder(Request $request, Course $course): RedirectResponse|JsonResponse
    {
        if ($request->filled('lesson_ids') && is_array($request->input('lesson_ids'))) {
            $ids = array_map('intval', $request->input('lesson_ids'));

            DB::transaction(function () use ($course, $ids): void {
                foreach ($ids as $index => $lessonId) {
                    $course->lessons()
                        ->where('id', $lessonId)
                        ->update(['sort_order' => $index + 1]);
                }
            });

            if ($request->expectsJson()) {
                return response()->json(['status' => 'ok']);
            }

            return redirect()
                ->route('admin.courses.show', $course)
                ->with('success', 'Urutan lesson berhasil diperbarui.');
        }

        $validated = $request->validate([
            'lesson_id' => ['required', 'integer'],
            'direction' => ['required', 'in:up,down'],
        ]);

        $lessons = $course->lessons()->orderBy('sort_order')->orderBy('id')->get()->values();
        $currentIndex = $lessons->search(fn (Lesson $item) => $item->id === (int) $validated['lesson_id']);

        if ($currentIndex === false) {
            return redirect()->route('admin.courses.show', $course);
        }

        $swapIndex = $validated['direction'] === 'up' ? $currentIndex - 1 : $currentIndex + 1;

        if ($swapIndex >= 0 && $swapIndex < $lessons->count()) {
            $currentLesson = $lessons[$currentIndex];
            $targetLesson = $lessons[$swapIndex];

            DB::transaction(function () use ($currentLesson, $targetLesson): void {
                $tempOrder = $currentLesson->sort_order;
                $currentLesson->update(['sort_order' => $targetLesson->sort_order]);
                $targetLesson->update(['sort_order' => $tempOrder]);
            });
        }

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('success', 'Urutan lesson berhasil diubah.');
    }

    public function uploadVideo(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        $this->ensureBelongsToCourse($course, $lesson);

        $hasExistingReadyVideo = $lesson->isVideoReady();

        $validator = Validator::make($request->all(), [
            'video' => [
                'required',
                'file',
                'mimetypes:video/mp4,video/webm,video/quicktime,video/x-m4v',
                'max:102400',
            ],
        ], [
            'video.required' => 'Silakan pilih file video terlebih dahulu.',
            'video.mimetypes' => 'Format video harus MP4, WebM, atau MOV.',
            'video.max' => 'Ukuran file video maksimal 100 MB.',
        ]);

        if ($validator->fails()) {
            $errorMsg = $validator->errors()->first('video');

            if (! $hasExistingReadyVideo) {
                $lesson->update([
                    'video_status' => Lesson::VIDEO_FAILED,
                    'video_error' => $errorMsg,
                ]);
            }

            return response()->json([
                'message' => $errorMsg,
                'video_status' => $hasExistingReadyVideo ? Lesson::VIDEO_READY : Lesson::VIDEO_FAILED,
            ], 422);
        }

        $oldPath = $lesson->video_path;

        if (! $hasExistingReadyVideo) {
            $lesson->update([
                'video_status' => Lesson::VIDEO_UPLOADING,
                'video_error' => null,
            ]);
        }

        try {
            $file = $request->file('video');
            $storedPath = Storage::disk('local')->putFile("videos/course-{$course->id}", $file);

            if (! $storedPath) {
                throw new \RuntimeException('Gagal menyimpan file video ke private storage.');
            }

            $lesson->update([
                'video_path' => $storedPath,
                'video_original_name' => $file->getClientOriginalName(),
                'video_mime' => $file->getClientMimeType() ?: 'video/mp4',
                'video_size' => $file->getSize(),
                'video_status' => Lesson::VIDEO_READY,
                'video_error' => null,
            ]);

            // Remove old video file if it is not shared by another lesson
            if ($oldPath && $oldPath !== $storedPath) {
                $shared = Lesson::where('video_path', $oldPath)
                    ->where('id', '!=', $lesson->id)
                    ->exists();

                if (! $shared && Storage::disk('local')->exists($oldPath)) {
                    Storage::disk('local')->delete($oldPath);
                }
            }

            return response()->json([
                'message' => 'Video berhasil diunggah dan siap diputar.',
                'video_status' => $lesson->video_status,
                'video_original_name' => $lesson->video_original_name,
                'formatted_size' => $lesson->formatted_size,
                'stream_url' => route('lessons.video', $lesson),
            ]);
        } catch (Throwable $e) {
            if (! $hasExistingReadyVideo) {
                $lesson->update([
                    'video_status' => Lesson::VIDEO_FAILED,
                    'video_error' => $e->getMessage(),
                ]);
            }

            return response()->json([
                'message' => 'Upload gagal: '.$e->getMessage(),
                'video_status' => $hasExistingReadyVideo ? Lesson::VIDEO_READY : Lesson::VIDEO_FAILED,
            ], 500);
        }
    }

    private function ensureBelongsToCourse(Course $course, Lesson $lesson): void
    {
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }
    }
}
