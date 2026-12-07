@extends('layouts.app')

@section('title', $course->title . ' — EduLearn')

@section('content')
<div class="space-y-6">
    {{-- Breadcrumb --}}
    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-2 text-xs font-semibold">
            <a href="{{ route('student.courses.index') }}" class="text-[#4B399E] hover:underline">&larr; Semua Course</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500">{{ $course->category }}</span>
        </div>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.courses.show', $course) }}"
               class="px-3.5 py-1.5 rounded-xl bg-[#4B399E]/10 text-[#4B399E] hover:bg-[#4B399E]/20 text-xs font-semibold transition">
                Kelola Course (Admin)
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 items-start">
        {{-- Left/Main: Video Player & Active Lesson Detail --}}
        <div class="lg:col-span-2 space-y-5">
            @if($activeLesson)
                <div class="rounded-3xl overflow-hidden bg-slate-950 shadow-lg aspect-video flex items-center justify-center relative">
                    @if($activeLesson->isVideoReady())
                        <video controls preload="metadata" class="w-full h-full object-contain bg-black" controlsList="nodownload">
                            <source src="{{ route('lessons.video', $activeLesson) }}" type="{{ $activeLesson->video_mime ?: 'video/mp4' }}">
                            Browser Anda tidak mendukung pemutar video HTML5.
                        </video>
                    @else
                        <div class="text-center text-white/80 p-8 max-w-md space-y-2">
                            <div class="w-12 h-12 rounded-2xl bg-white/10 mx-auto flex items-center justify-center">
                                <svg class="w-6 h-6 text-[#F37037]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-base">Video belum tersedia</p>
                            <p class="text-xs text-white/60">
                                Status video lesson ini saat ini: <span class="uppercase font-bold text-[#F37037]">{{ $activeLesson->video_status }}</span>.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Active Lesson Info & Complete Button --}}
                <div class="rounded-3xl border border-slate-100 bg-[#F4F5F9] p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#4B399E]">
                                Lesson {{ $activeLesson->sort_order }} &bull; {{ $activeLesson->duration_minutes }} Menit
                            </span>
                            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">{{ $activeLesson->title }}</h1>
                        </div>

                        @php $isDone = $completedLessonIds->has($activeLesson->id); @endphp
                        <form action="{{ route('student.lessons.progress', [$course, $activeLesson]) }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer {{ $isDone ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-[#F37037] text-white hover:bg-[#E05C24]' }}">
                                {{ $isDone ? '✓ Selesai Dipelajari' : 'Tandai Selesai' }}
                            </button>
                        </form>
                    </div>

                    @if($activeLesson->description)
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $activeLesson->description }}</p>
                    @endif

                    <div class="pt-3 border-t border-slate-200/70">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Tentang Course</h2>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ $course->title }}</p>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $course->description }}</p>
                    </div>
                </div>
            @else
                <div class="rounded-3xl border border-dashed border-slate-200 p-12 text-center text-sm text-slate-500">
                    Course ini belum memiliki lesson.
                </div>
            @endif
        </div>

        {{-- Right: Ordered Lesson Playlist --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Daftar Lesson</h2>
                <span class="text-xs font-semibold text-[#4B399E]">
                    {{ $completedLessonIds->count() }}/{{ $course->lessons->count() }} selesai
                </span>
            </div>

            <div class="space-y-2.5">
                @foreach($course->lessons as $lesson)
                    @php
                        $isActive = $activeLesson && $activeLesson->id === $lesson->id;
                        $isCompleted = $completedLessonIds->has($lesson->id);
                    @endphp
                    <a href="{{ route('student.courses.show', ['course' => $course, 'lesson' => $lesson->id]) }}"
                       class="flex items-start gap-3 p-3.5 rounded-2xl transition {{ $isActive ? 'bg-[#4B399E] text-white shadow-md shadow-[#4B399E]/20' : 'bg-[#F4F5F9] hover:bg-slate-200/70 text-slate-800' }}">
                        <span class="w-7 h-7 rounded-xl flex items-center justify-center text-xs font-bold shrink-0
                            {{ $isActive ? 'bg-[#F37037] text-white' : ($isCompleted ? 'bg-emerald-100 text-emerald-700' : 'bg-white text-[#4B399E]') }}">
                            {{ $isCompleted && ! $isActive ? '✓' : $lesson->sort_order }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold leading-snug line-clamp-2">{{ $lesson->title }}</p>
                            <div class="mt-1 flex items-center gap-2 text-[11px] {{ $isActive ? 'text-white/75' : 'text-slate-500' }}">
                                <span>{{ $lesson->duration_minutes }} min</span>
                                <span>&bull;</span>
                                <span>{{ $lesson->video_status === 'ready' ? 'Video Ready' : ucfirst($lesson->video_status) }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
