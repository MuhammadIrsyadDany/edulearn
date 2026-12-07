@extends('layouts.app')

@section('title', 'Manage Courses — EduLearn Admin')

@section('content')
<div class="space-y-8">
    {{-- Header & Action --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Course Management</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola daftar course, status publikasi, urutan lesson, dan unggah video materi.</p>
        </div>

        <a href="{{ route('admin.courses.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#F37037] hover:bg-[#E05C24] text-white text-sm font-semibold shadow-md shadow-[#F37037]/25 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Course</span>
        </a>
    </div>

    {{-- Summary Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-[#F4F5F9] p-4">
            <p class="text-xs font-semibold text-slate-500">Total Courses</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_courses'] }}</p>
        </div>
        <div class="rounded-2xl bg-[#F4F5F9] p-4">
            <p class="text-xs font-semibold text-slate-500">Published</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['published_courses'] }}</p>
        </div>
        <div class="rounded-2xl bg-[#F4F5F9] p-4">
            <p class="text-xs font-semibold text-slate-500">Total Lessons</p>
            <p class="text-2xl font-bold text-[#4B399E] mt-1">{{ $stats['total_lessons'] }}</p>
        </div>
        <div class="rounded-2xl bg-[#F4F5F9] p-4">
            <p class="text-xs font-semibold text-slate-500">Videos Ready</p>
            <p class="text-2xl font-bold text-[#F37037] mt-1">{{ $stats['ready_videos'] }}</p>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex items-center gap-2 flex-wrap">
        @foreach(['all' => 'Semua', 'published' => 'Published', 'draft' => 'Draft'] as $key => $label)
            <a href="{{ route('admin.courses.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search ?: null])) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold transition {{ $status === $key ? 'bg-[#4B399E] text-white' : 'bg-[#F4F5F9] text-slate-600 hover:bg-slate-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Courses Grid --}}
    @if($courses->isEmpty())
        <div class="rounded-3xl border border-dashed border-slate-200 p-12 text-center">
            <p class="text-slate-600 font-medium">Belum ada course yang ditemukan.</p>
            <a href="{{ route('admin.courses.create') }}" class="inline-block mt-3 text-sm font-semibold text-[#F37037] hover:underline">
                Buat course pertama Anda &rarr;
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="rounded-3xl border border-slate-100 bg-white shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                    {{-- Cover Header --}}
                    <div class="relative h-44 bg-gradient-to-br {{ $course->gradient_class }} p-5 flex flex-col justify-between text-white">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 bg-black/25 backdrop-blur-md px-3 py-1.5 rounded-full">
                                <span class="w-5 h-5 rounded-full bg-white/25 flex items-center justify-center text-[10px] font-bold">
                                    {{ strtoupper(substr($course->instructor_name, 0, 1)) }}
                                </span>
                                <span class="text-xs font-medium truncate max-w-[130px]">{{ $course->instructor_name }}</span>
                            </div>

                            <span class="px-3 py-1 rounded-lg bg-[#F37037] text-white text-xs font-semibold shadow-sm">
                                {{ $course->total_duration_minutes }} min
                            </span>
                        </div>

                        <div class="rounded-2xl bg-black/35 backdrop-blur-md p-3.5">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-white/75">{{ $course->category }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $course->isPublished() ? 'bg-emerald-400/20 text-emerald-200' : 'bg-amber-400/20 text-amber-200' }}">
                                    {{ $course->status }}
                                </span>
                            </div>
                            <h2 class="font-bold text-sm leading-snug line-clamp-2">{{ $course->title }}</h2>
                        </div>
                    </div>

                    {{-- Body & Actions --}}
                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <div>
                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $course->description }}</p>
                            <div class="mt-3 flex items-center gap-3 text-xs text-slate-600 font-medium">
                                <span>{{ $course->lessons_count }} Lessons</span>
                                <span>&bull;</span>
                                <span>{{ $course->lessons->where('video_status', 'ready')->count() }} Video Ready</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
                            <a href="{{ route('admin.courses.show', $course) }}"
                               class="flex-1 text-center py-2 px-3 rounded-xl bg-[#4B399E] hover:bg-[#3B2B85] text-white text-xs font-semibold transition">
                                Kelola Lesson
                            </a>
                            <a href="{{ route('admin.courses.edit', $course) }}"
                               class="py-2 px-3 rounded-xl bg-[#F4F5F9] hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST"
                                  onsubmit="return confirm('Hapus course ini beserta semua lesson-nya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="py-2 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
