<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EduLearn — Simple E-Learning Platform')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#4B399E] text-slate-800 antialiased selection:bg-[#F37037]/20 selection:text-[#4B399E]">

<div class="min-h-screen flex flex-col lg:flex-row lg:p-4 lg:gap-0">
    {{-- Mobile Header --}}
    <div class="flex items-center justify-between px-5 py-4 lg:hidden text-white">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-[#F37037] text-white flex items-center justify-center font-bold text-lg shadow-sm">E</span>
            <span class="font-bold text-lg tracking-tight">EduLearn</span>
        </a>
        <button type="button" onclick="document.getElementById('mobile-sidebar').classList.toggle('hidden')" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    {{-- Sidebar --}}
    <aside id="mobile-sidebar" class="hidden lg:flex lg:w-64 lg:shrink-0 lg:sticky lg:top-4 lg:h-[calc(100vh-2rem)] lg:self-start lg:overflow-y-auto flex-col justify-between text-white px-5 lg:pr-0 py-6">
        <div>
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="hidden lg:flex items-center gap-3 px-3 mb-10">
                <span class="w-10 h-10 rounded-xl bg-[#F37037] text-white flex items-center justify-center font-extrabold text-xl shadow-sm">E</span>
                <div>
                    <span class="font-bold text-xl tracking-tight block leading-none">EduLearn</span>
                    <span class="text-[11px] text-white/60 font-medium">E-Learning Platform</span>
                </div>
            </a>

            {{-- Navigation --}}
            <nav class="space-y-2">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.courses.index') }}"
                       class="flex items-center gap-3.5 px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.courses.index', 'admin.courses.show', 'admin.courses.edit') ? 'edu-nav-active font-semibold' : 'text-white/75 hover:text-white hover:bg-white/10 rounded-l-full' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span>Manage Courses</span>
                    </a>

                    <a href="{{ route('admin.courses.create') }}"
                       class="flex items-center gap-3.5 px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.courses.create') ? 'edu-nav-active font-semibold' : 'text-white/75 hover:text-white hover:bg-white/10 rounded-l-full' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Create Course</span>
                    </a>

                    <a href="{{ route('student.courses.index') }}"
                       class="flex items-center gap-3.5 px-4 py-3 text-sm font-medium transition {{ request()->routeIs('student.*') ? 'edu-nav-active font-semibold' : 'text-white/75 hover:text-white hover:bg-white/10 rounded-l-full' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>Student View</span>
                    </a>
                @else
                    <a href="{{ route('student.courses.index') }}"
                       class="flex items-center gap-3.5 px-4 py-3 text-sm font-medium transition {{ request()->routeIs('student.courses.index') ? 'edu-nav-active font-semibold' : 'text-white/75 hover:text-white hover:bg-white/10 rounded-l-full' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Home</span>
                    </a>

                    <a href="{{ route('student.courses.index', ['filter' => 'in_progress']) }}"
                       class="flex items-center gap-3.5 px-4 py-3 text-sm font-medium transition text-white/75 hover:text-white hover:bg-white/10 rounded-l-full">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Courses</span>
                    </a>
                @endif
            </nav>
        </div>

        {{-- Bottom Support / Role Card --}}
        <div class="mt-8 lg:mr-5 rounded-2xl bg-white/10 p-4 border border-white/10">
            <p class="text-sm font-semibold text-white">
                {{ auth()->user()->isAdmin() ? 'Admin Studio' : 'Learning Hub' }}
            </p>
            <p class="text-xs text-white/70 mt-1 leading-relaxed">
                {{ auth()->user()->isAdmin() ? 'Kelola course, susun lesson, & unggah video privat.' : 'Akses materi video terstruktur kapan saja.' }}
            </p>
            <div class="mt-3 flex items-center justify-between">
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-[#F37037] text-white">
                    {{ strtoupper(auth()->user()->role) }}
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-medium text-white/80 hover:text-white underline underline-offset-2 cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main White Content Panel --}}
    <main class="flex-1 bg-white rounded-t-[28px] lg:rounded-[28px] shadow-2xl min-h-[calc(100vh-2rem)] flex flex-col overflow-hidden">
        {{-- Top Bar --}}
        <header class="px-6 lg:px-10 pt-6 pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100">
            {{-- Search --}}
            <form action="{{ auth()->user()->isAdmin() && request()->routeIs('admin.*') ? route('admin.courses.index') : route('student.courses.index') }}" method="GET" class="relative w-full sm:max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search courses, topics, or categories..."
                       class="w-full pl-11 pr-4 py-2.5 rounded-full bg-[#F4F5F9] text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4B399E]/30 transition">
            </form>

            {{-- User Info & Action --}}
            <div class="flex items-center justify-between sm:justify-end gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-[#4B399E]/10 text-[#4B399E] flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="text-left">
                        <p class="text-sm font-semibold text-slate-800 leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-400 font-medium capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Logout"
                            class="w-10 h-10 rounded-xl bg-[#F37037] hover:bg-[#E05C24] text-white flex items-center justify-center shadow-sm shadow-[#F37037]/30 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-6 lg:px-10 pt-5 space-y-3">
            @if(session('success'))
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Page Content --}}
        <div class="flex-1 px-6 lg:px-10 py-6">
            @yield('content')
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
