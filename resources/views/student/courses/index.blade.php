@extends('layouts.app')

@section('title', 'Courses — EduLearn')

@section('content')
<div class="space-y-8">
    {{-- Header & Category Filter --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Your Courses</h1>
            <p class="text-sm text-slate-500 mt-1">Pilih course untuk mulai menonton materi video secara berurutan.</p>
        </div>

        @if($categories->isNotEmpty())
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('student.courses.index', array_filter(['q' => $search ?: null])) }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $category === '' ? 'bg-[#4B399E] text-white' : 'bg-[#F4F5F9] text-slate-600 hover:bg-slate-200' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('student.courses.index', array_filter(['category' => $cat, 'q' => $search ?: null])) }}"
                       class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $category === $cat ? 'bg-[#4B399E] text-white' : 'bg-[#F4F5F9] text-slate-600 hover:bg-slate-200' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Courses Grid --}}
    @if($courses->isEmpty())
        <div class="rounded-3xl border border-dashed border-slate-200 p-12 text-center">
            <p class="text-slate-600 font-medium">Belum ada course yang dipublikasikan.</p>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.courses.index') }}" class="inline-block mt-3 text-sm font-semibold text-[#F37037] hover:underline">
                    Kelola Course di Admin &rarr;
                </a>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($courses as $course)
                @php
                    $totalLessons = $course->lessons->count();
                    $completedCount = $course->lessons->filter(fn ($l) => $completedLessonIds->has($l->id))->count();
                    $progressPct = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;
                @endphp

                <a href="{{ route('student.courses.show', $course) }}"
                   class="group relative h-64 rounded-[26px] bg-gradient-to-br {{ $course->gradient_class }} p-6 flex flex-col justify-between text-white shadow-md hover:shadow-xl hover:-translate-y-0.5 transition duration-200 overflow-hidden">
                    {{-- Subtle Decorative Glow --}}
                    <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>

                    {{-- Top Row: Instructor & Duration Badge --}}
                    <div class="relative flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-full bg-white/20 backdrop-blur flex items-center justify-center font-bold text-sm border border-white/20">
                                {{ strtoupper(substr($course->instructor_name, 0, 1)) }}
                            </span>
                            <div>
                                <p class="text-sm font-semibold leading-tight">{{ $course->instructor_name }}</p>
                                @if($course->instructor_handle)
                                    <p class="text-xs text-white/70">{{ $course->instructor_handle }}</p>
                                @endif
                            </div>
                        </div>

                        <span class="px-3.5 py-1.5 rounded-xl bg-[#F37037] text-white text-xs font-bold shadow-sm">
                            {{ $course->total_duration_minutes }} min
                        </span>
                    </div>

                    {{-- Bottom Frosted Glass Card Overlay --}}
                    <div class="relative rounded-2xl bg-black/35 backdrop-blur-md p-4 border border-white/10 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-white/75">{{ $course->category }}</span>
                            <span class="text-[11px] font-semibold text-white/90">{{ $totalLessons }} lessons</span>
                        </div>

                        <h2 class="text-base sm:text-lg font-bold leading-snug group-hover:text-white transition line-clamp-2">
                            {{ $course->title }}
                        </h2>

                        @if($totalLessons > 0)
                            <div class="flex items-center gap-3 pt-1">
                                <div class="flex-1 h-1.5 rounded-full bg-white/20 overflow-hidden">
                                    <div class="h-full bg-[#F37037] rounded-full" style="width: {{ $progressPct }}%"></div>
                                </div>
                                <span class="text-[11px] font-semibold text-white/85">{{ $completedCount }}/{{ $totalLessons }}</span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
