<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $courses = Course::published()
            ->with(['lessons' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->latest()
            ->get();

        $completedLessonIds = LessonProgress::where('user_id', $request->user()->id)
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->flip();

        if ($request->query('filter') === 'in_progress') {
            $courses = $courses->filter(function (Course $course) use ($completedLessonIds) {
                $total = $course->lessons->count();
                if ($total === 0) {
                    return true;
                }
                $done = $course->lessons->filter(fn ($l) => $completedLessonIds->has($l->id))->count();

                return $done < $total;
            })->values();
        }

        $categories = Course::published()
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values();

        return view('student.courses.index', compact(
            'courses',
            'completedLessonIds',
            'categories',
            'search',
            'category'
        ));
    }

    public function show(Request $request, Course $course): View
    {
        if (! $course->isPublished()) {
            abort(404);
        }

        $course->load(['lessons' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);

        $requestedLessonId = (int) $request->query('lesson', 0);
        $activeLesson = $course->lessons->firstWhere('id', $requestedLessonId)
            ?? $course->lessons->first();

        $completedLessonIds = LessonProgress::where('user_id', $request->user()->id)
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->flip();

        return view('student.courses.show', compact(
            'course',
            'activeLesson',
            'completedLessonIds'
        ));
    }

    public function toggleProgress(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        if (! $course->isPublished() || $lesson->course_id !== $course->id) {
            abort(404);
        }

        $existing = LessonProgress::where('user_id', $request->user()->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        if ($existing && $existing->completed_at) {
            $existing->delete();
        } else {
            LessonProgress::updateOrCreate(
                ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id],
                ['completed_at' => now()]
            );
        }

        return redirect()->route('student.courses.show', [
            'course' => $course,
            'lesson' => $lesson->id,
        ]);
    }
}
