@extends('layouts.app')

@section('title', 'Edit Course — EduLearn Admin')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.courses.show', $course) }}" class="text-xs font-semibold text-[#4B399E] hover:underline">&larr; Kembali ke Detail Course</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Edit Course</h1>
        </div>
    </div>

    <form action="{{ route('admin.courses.update', $course) }}" method="POST" class="rounded-3xl border border-slate-100 bg-white p-6 lg:p-8 shadow-sm space-y-6">
        @csrf
        @method('PUT')
        @include('admin.courses._form')

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.courses.show', $course) }}" class="px-5 py-2.5 rounded-xl bg-[#F4F5F9] hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#4B399E] hover:bg-[#3B2B85] text-white text-sm font-semibold shadow-md shadow-[#4B399E]/20 transition cursor-pointer">
                Perbarui Course
            </button>
        </div>
    </form>
</div>
@endsection
