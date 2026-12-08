@extends('layouts.app')

@section('title', $course->title . ' — Kelola Lesson')

@section('content')
<div class="space-y-8">
    {{-- Course Header Banner --}}
    <div class="rounded-3xl bg-gradient-to-r {{ $course->gradient_class }} text-white p-6 lg:p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('admin.courses.index') }}" class="text-xs font-semibold text-white/80 hover:text-white">&larr; Manage Courses</a>
                <span class="text-white/40">/</span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $course->isPublished() ? 'bg-emerald-400/25 text-emerald-100' : 'bg-amber-400/25 text-amber-100' }}">
                    {{ $course->status }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/15">{{ $course->category }}</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold leading-tight">{{ $course->title }}</h1>
            <p class="text-sm text-white/80 leading-relaxed">{{ $course->description }}</p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.courses.edit', $course) }}"
               class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                Edit Info Course
            </a>
            @if($course->isPublished())
                <a href="{{ route('student.courses.show', $course) }}"
                   class="px-4 py-2.5 rounded-xl bg-[#F37037] hover:bg-[#E05C24] text-white text-xs font-semibold transition">
                    Preview Student View
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        {{-- Left/Main: Lesson List & XHR Upload --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">Daftar Lesson ({{ $course->lessons->count() }})</h2>
                <span class="text-xs text-slate-500">Gunakan tombol &uarr; / &darr; untuk mengurutkan lesson</span>
            </div>

            @if($course->lessons->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-200 p-10 text-center text-sm text-slate-500">
                    Belum ada lesson pada course ini. Tambahkan lesson pertama melalui form di sebelah kanan.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($course->lessons as $index => $lesson)
                        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-4" data-lesson-card="{{ $lesson->id }}">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <span class="w-8 h-8 rounded-xl bg-[#4B399E]/10 text-[#4B399E] flex items-center justify-center font-bold text-sm shrink-0">
                                        {{ $lesson->sort_order }}
                                    </span>
                                    <div>
                                        <h3 class="font-bold text-slate-900 text-base">{{ $lesson->title }}</h3>
                                        @if($lesson->description)
                                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $lesson->description }}</p>
                                        @endif
                                        <div class="mt-2 flex items-center gap-2 flex-wrap">
                                            <span class="text-[11px] font-semibold text-slate-500 bg-[#F4F5F9] px-2.5 py-1 rounded-lg">
                                                {{ $lesson->duration_minutes }} menit
                                            </span>
                                            <span data-status-badge="{{ $lesson->id }}"
                                                  class="text-[11px] font-bold uppercase px-2.5 py-1 rounded-lg
                                                  {{ $lesson->video_status === 'ready' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                                  {{ $lesson->video_status === 'uploading' ? 'bg-amber-100 text-amber-700' : '' }}
                                                  {{ $lesson->video_status === 'failed' ? 'bg-rose-100 text-rose-700' : '' }}
                                                  {{ $lesson->video_status === 'pending' ? 'bg-slate-100 text-slate-600' : '' }}">
                                                Video: {{ $lesson->video_status }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Reorder + Edit + Delete --}}
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <form action="{{ route('admin.lessons.reorder', $course) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" @disabled($loop->first)
                                                class="p-2 rounded-lg bg-[#F4F5F9] hover:bg-slate-200 disabled:opacity-40 text-slate-700 text-xs font-bold cursor-pointer" title="Naikkan urutan">
                                            &uarr;
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.lessons.reorder', $course) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" @disabled($loop->last)
                                                class="p-2 rounded-lg bg-[#F4F5F9] hover:bg-slate-200 disabled:opacity-40 text-slate-700 text-xs font-bold cursor-pointer" title="Turunkan urutan">
                                            &darr;
                                        </button>
                                    </form>
                                    <button type="button"
                                            onclick="document.getElementById('edit-lesson-{{ $lesson->id }}').classList.toggle('hidden')"
                                            class="px-3 py-2 rounded-lg bg-[#F4F5F9] hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.lessons.destroy', [$course, $lesson]) }}" method="POST"
                                          onsubmit="return confirm('Hapus lesson ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Collapsible Edit Form --}}
                            <form id="edit-lesson-{{ $lesson->id }}" action="{{ route('admin.lessons.update', [$course, $lesson]) }}" method="POST"
                                  class="hidden rounded-xl bg-[#F4F5F9] p-4 space-y-3">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Lesson</label>
                                        <input type="text" name="title" value="{{ $lesson->title }}" required
                                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Durasi (menit)</label>
                                        <input type="number" name="duration_minutes" value="{{ $lesson->duration_minutes }}" min="1" required
                                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                                    <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">{{ $lesson->description }}</textarea>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" onclick="document.getElementById('edit-lesson-{{ $lesson->id }}').classList.add('hidden')"
                                            class="px-3 py-1.5 rounded-lg bg-white text-slate-600 text-xs font-semibold cursor-pointer">Batal</button>
                                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#4B399E] text-white text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
                                </div>
                            </form>

                            {{-- Asynchronous XHR Video Upload Box --}}
                            <div class="rounded-xl bg-[#F4F5F9] p-4 space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div class="text-xs text-slate-600" data-video-meta="{{ $lesson->id }}">
                                        @if($lesson->video_status === 'ready')
                                            <span class="font-semibold text-emerald-700">{{ $lesson->video_original_name }}</span>
                                            <span class="text-slate-400 ml-1">({{ $lesson->formatted_size }})</span>
                                        @elseif($lesson->video_status === 'failed')
                                            <span class="text-rose-600 font-medium">Upload gagal: {{ $lesson->video_error }}</span>
                                        @else
                                            <span>Belum ada file video (MP4/WebM/MOV, maks 100 MB).</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @if($lesson->isVideoReady())
                                            <a href="{{ route('lessons.video', $lesson) }}" target="_blank"
                                               class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                                                Test Stream
                                            </a>
                                        @endif

                                        <label class="px-3.5 py-1.5 rounded-lg bg-[#F37037] hover:bg-[#E05C24] text-white text-xs font-semibold cursor-pointer transition">
                                            <span>{{ $lesson->video_status === 'ready' ? 'Ganti Video' : 'Upload Video' }}</span>
                                            <input type="file" accept="video/mp4,video/webm,video/quicktime" class="hidden"
                                                   onchange="uploadLessonVideo(this, {{ $lesson->id }}, '{{ route('admin.lessons.upload-video', [$course, $lesson]) }}')">
                                        </label>
                                    </div>
                                </div>

                                {{-- XHR Upload Progress Bar --}}
                                <div id="upload-progress-wrap-{{ $lesson->id }}" class="hidden space-y-1.5">
                                    <div class="flex items-center justify-between text-[11px] font-semibold">
                                        <span id="upload-status-text-{{ $lesson->id }}" class="text-[#4B399E]">Mengunggah video...</span>
                                        <span id="upload-percent-{{ $lesson->id }}" class="text-slate-700">0%</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                                        <div id="upload-bar-{{ $lesson->id }}" class="h-full bg-[#F37037] transition-all duration-150" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Right: Add New Lesson Form --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sticky top-6">
            <h2 class="text-lg font-bold text-slate-900">Tambah Lesson Baru</h2>
            <p class="text-xs text-slate-500 mt-1 mb-5">Lesson baru akan ditambahkan di urutan paling bawah.</p>

            <form action="{{ route('admin.lessons.store', $course) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="lesson-title" class="block text-xs font-semibold text-slate-600 mb-1.5">Judul Lesson</label>
                    <input id="lesson-title" type="text" name="title" required
                           placeholder="Contoh: 1. Setup Environment"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm">
                </div>

                <div>
                    <label for="lesson-duration" class="block text-xs font-semibold text-slate-600 mb-1.5">Estimasi Durasi (Menit)</label>
                    <input id="lesson-duration" type="number" name="duration_minutes" value="15" min="1" max="600" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm">
                </div>

                <div>
                    <label for="lesson-desc" class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi Singkat</label>
                    <textarea id="lesson-desc" name="description" rows="3"
                              placeholder="Ringkasan materi pada lesson ini..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm"></textarea>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-[#4B399E] hover:bg-[#3B2B85] text-white text-sm font-semibold shadow-md shadow-[#4B399E]/20 transition cursor-pointer">
                    + Tambah Lesson
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function uploadLessonVideo(input, lessonId, uploadUrl) {
    const file = input.files[0];
    if (!file) return;

    const wrap = document.getElementById(`upload-progress-wrap-${lessonId}`);
    const bar = document.getElementById(`upload-bar-${lessonId}`);
    const percentText = document.getElementById(`upload-percent-${lessonId}`);
    const statusText = document.getElementById(`upload-status-text-${lessonId}`);
    const badge = document.querySelector(`[data-status-badge="${lessonId}"]`);
    const meta = document.querySelector(`[data-video-meta="${lessonId}"]`);

    wrap.classList.remove('hidden');
    bar.style.width = '0%';
    bar.classList.remove('bg-emerald-500', 'bg-rose-500');
    bar.classList.add('bg-[#F37037]');
    percentText.textContent = '0%';
    statusText.textContent = `Mengunggah ${file.name}...`;

    if (badge) {
        badge.textContent = 'Video: uploading';
        badge.className = 'text-[11px] font-bold uppercase px-2.5 py-1 rounded-lg bg-amber-100 text-amber-700';
    }

    const formData = new FormData();
    formData.append('video', file);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', uploadUrl, true);
    xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
    xhr.setRequestHeader('Accept', 'application/json');

    xhr.upload.addEventListener('progress', function (e) {
        if (e.lengthComputable) {
            const pct = Math.round((e.loaded / e.total) * 100);
            bar.style.width = pct + '%';
            percentText.textContent = pct + '%';
        }
    });

    xhr.onload = function () {
        let data = {};
        try {
            data = JSON.parse(xhr.responseText);
        } catch (err) {}

        if (xhr.status >= 200 && xhr.status < 300) {
            bar.style.width = '100%';
            bar.classList.remove('bg-[#F37037]');
            bar.classList.add('bg-emerald-500');
            statusText.textContent = 'Upload selesai & video siap diputar!';
            if (badge) {
                badge.textContent = 'Video: ready';
                badge.className = 'text-[11px] font-bold uppercase px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700';
            }
            if (meta) {
                meta.innerHTML = `<span class="font-semibold text-emerald-700">${data.video_original_name}</span> <span class="text-slate-400 ml-1">(${data.formatted_size || ''})</span>`;
            }
        } else {
            bar.classList.remove('bg-[#F37037]');
            bar.classList.add('bg-rose-500');
            statusText.textContent = data.message || 'Upload gagal.';
            const keptReady = data.video_status === 'ready';
            if (badge) {
                badge.textContent = keptReady ? 'Video: ready' : 'Video: failed';
                badge.className = keptReady
                    ? 'text-[11px] font-bold uppercase px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700'
                    : 'text-[11px] font-bold uppercase px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700';
            }
            if (meta && !keptReady) {
                meta.innerHTML = `<span class="text-rose-600 font-medium">${data.message || 'Gagal mengunggah video.'}</span>`;
            }
        }
        input.value = '';
    };

    xhr.onerror = function () {
        bar.classList.remove('bg-[#F37037]');
        bar.classList.add('bg-rose-500');
        statusText.textContent = 'Koneksi terputus saat mengunggah video.';
        if (badge) {
            badge.textContent = 'Video: failed';
            badge.className = 'text-[11px] font-bold uppercase px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700';
        }
        input.value = '';
    };

    xhr.send(formData);
}
</script>
@endpush
