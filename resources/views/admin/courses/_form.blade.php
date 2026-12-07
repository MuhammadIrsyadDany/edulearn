@php
    $isEdit = isset($course);
@endphp

<div class="space-y-5">
    <div>
        <label for="title" class="block text-xs font-semibold text-slate-600 mb-1.5">Judul Course</label>
        <input id="title" type="text" name="title" value="{{ old('title', $course->title ?? '') }}" required
               placeholder="Contoh: Mastering Laravel & Modern Web Architecture"
               class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm transition">
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi Course</label>
        <textarea id="description" name="description" rows="4" required
                  placeholder="Jelaskan materi yang akan dipelajari student pada course ini..."
                  class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm transition">{{ old('description', $course->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="category" class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori</label>
            <input id="category" type="text" name="category" value="{{ old('category', $course->category ?? 'Web Development') }}" required
                   placeholder="Web Development"
                   class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm transition">
        </div>

        <div>
            <label for="status" class="block text-xs font-semibold text-slate-600 mb-1.5">Status Publikasi</label>
            <select id="status" name="status" required
                    class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm transition">
                <option value="draft" @selected(old('status', $course->status ?? 'draft') === 'draft')>Draft (Hanya Admin)</option>
                <option value="published" @selected(old('status', $course->status ?? '') === 'published')>Published (Tampil ke Student)</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="instructor_name" class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Instruktur</label>
            <input id="instructor_name" type="text" name="instructor_name"
                   value="{{ old('instructor_name', $course->instructor_name ?? auth()->user()->name) }}" required
                   class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm transition">
        </div>

        <div>
            <label for="instructor_handle" class="block text-xs font-semibold text-slate-600 mb-1.5">Handle Instruktur (Opsional)</label>
            <input id="instructor_handle" type="text" name="instructor_handle"
                   value="{{ old('instructor_handle', $course->instructor_handle ?? '@edulearn') }}"
                   class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm transition">
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-2">Tema Cover Kartu</label>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach($themes as $key => $theme)
                <label class="cursor-pointer">
                    <input type="radio" name="cover_theme" value="{{ $key }}" class="peer sr-only"
                           @checked(old('cover_theme', $course->cover_theme ?? 'indigo') === $key)>
                    <div class="rounded-2xl p-3 border-2 border-transparent peer-checked:border-[#F37037] bg-[#F4F5F9] transition text-center">
                        <div class="h-8 rounded-xl bg-gradient-to-r {{ $theme['gradient'] }} mb-1.5"></div>
                        <span class="text-[11px] font-semibold text-slate-700">{{ $theme['label'] }}</span>
                    </div>
                </label>
            @endforeach
        </div>
    </div>
</div>
