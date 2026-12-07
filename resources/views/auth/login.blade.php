<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EduLearn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#4B399E] flex items-center justify-center p-4 sm:p-6">

<div class="w-full max-w-4xl bg-white rounded-[28px] shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12">
    {{-- Left Brand Showcase --}}
    <div class="md:col-span-5 bg-[#4E3BA6] text-white p-8 lg:p-9 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3 mb-7">
                <span class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-extrabold text-lg">E</span>
                <span class="font-bold text-lg tracking-tight">EduLearn</span>
            </div>

            <h1 class="text-2xl lg:text-[28px] font-extrabold leading-tight tracking-tight">
                Simple E-Learning Platform
            </h1>
            <p class="mt-3 text-xs sm:text-sm text-white/75 leading-relaxed">
                Sign in as a Student to watch course videos, or as an Admin to manage courses, lessons, and video uploads.
            </p>
        </div>

        {{-- Illustration Card --}}
        <div class="mt-8 rounded-2xl bg-white/10 border border-white/10 p-5 flex flex-col items-center justify-center text-center">
            <div class="w-36 h-32 rounded-2xl bg-[#3D2C8D] flex items-center justify-center shadow-inner mb-3 overflow-hidden">
                <svg viewBox="0 0 160 130" class="w-32 h-28" fill="none" xmlns="http://www.w3.org/2000/svg">
                    {{-- Desk --}}
                    <path d="M26 88 L92 56 L136 78 L70 110 Z" fill="#F8FAFC"/>
                    <path d="M26 88 L70 110 L70 116 L26 94 Z" fill="#CBD5E1"/>
                    <path d="M70 110 L136 78 L136 84 L70 116 Z" fill="#94A3B8"/>
                    {{-- Monitor --}}
                    <path d="M76 42 L116 24 L116 58 L76 76 Z" fill="#0F172A" stroke="#334155" stroke-width="2"/>
                    <path d="M80 45 L112 30 L112 54 L80 69 Z" fill="#1E293B"/>
                    <path d="M84 48 L104 39" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M84 54 L108 43" stroke="#F37037" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M84 60 L98 54" stroke="#A78BFA" stroke-width="2.5" stroke-linecap="round"/>
                    {{-- Monitor Stand --}}
                    <path d="M94 67 L98 65 L98 76 L94 78 Z" fill="#64748B"/>
                    {{-- Person --}}
                    <circle cx="58" cy="48" r="8" fill="#FDBA74"/>
                    <path d="M51 45 C52 39, 64 38, 65 46 C62 43, 55 43, 51 45 Z" fill="#1E293B"/>
                    <path d="M47 62 C47 56, 67 56, 68 64 L66 82 L49 82 Z" fill="#F37037"/>
                    {{-- Chair --}}
                    <path d="M38 72 L52 79 L52 98 L38 91 Z" fill="#E2E8F0"/>
                    <path d="M46 95 L46 108" stroke="#94A3B8" stroke-width="3" stroke-linecap="round"/>
                    <path d="M38 108 L54 108" stroke="#64748B" stroke-width="3" stroke-linecap="round"/>
                </svg>
            </div>
            <p class="text-[11px] font-medium tracking-wide text-white/75">
                Laravel &bull; Role-Based Access
            </p>
        </div>
    </div>

    {{-- Right Login Form --}}
    <div class="md:col-span-7 p-8 lg:p-11 flex flex-col justify-center">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Sign in to your account</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Access is separated automatically by your Admin or Student role.
            </p>
        </div>

        {{-- Segmented Demo Role Selector --}}
        <div class="mb-6 rounded-2xl bg-[#F4F5F9] p-1.5 grid grid-cols-2 gap-1.5">
            <button type="button" id="tab-student" onclick="selectDemoRole('student')"
                    class="py-2.5 px-4 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-[#4B399E] shadow-sm">
                Student Demo
            </button>
            <button type="button" id="tab-admin" onclick="selectDemoRole('admin')"
                    class="py-2.5 px-4 rounded-xl text-xs font-bold transition cursor-pointer text-slate-500 hover:text-slate-700">
                Admin Demo
            </button>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email', 'student@edulearn.test') }}" required autofocus
                       placeholder="nama@edulearn.test"
                       class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm text-slate-800 transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                <input id="password" type="password" name="password" value="password" required
                       placeholder="••••••••"
                       class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm text-slate-800 transition">
            </div>

            <div class="pt-1">
                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-[#4B399E] hover:bg-[#3B2B85] text-white font-semibold text-sm shadow-lg shadow-[#4B399E]/25 transition cursor-pointer">
                    Sign In to EduLearn
                </button>
            </div>
        </form>

        <p id="demo-hint" class="mt-4 text-[11px] text-slate-400 text-center">
            Demo Student: <span class="font-semibold text-slate-600">Muhammad Irsyad Dany</span> (student@edulearn.test)
        </p>
    </div>
</div>

<script>
function selectDemoRole(role) {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const tabStudent = document.getElementById('tab-student');
    const tabAdmin = document.getElementById('tab-admin');
    const hint = document.getElementById('demo-hint');

    const activeClasses = 'py-2.5 px-4 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-[#4B399E] shadow-sm';
    const inactiveClasses = 'py-2.5 px-4 rounded-xl text-xs font-bold transition cursor-pointer text-slate-500 hover:text-slate-700';

    if (role === 'admin') {
        emailInput.value = 'admin@edulearn.test';
        passwordInput.value = 'password';
        tabAdmin.className = activeClasses;
        tabStudent.className = inactiveClasses;
        hint.innerHTML = 'Demo Admin: <span class="font-semibold text-slate-600">Hasna Nabila</span> (admin@edulearn.test)';
    } else {
        emailInput.value = 'student@edulearn.test';
        passwordInput.value = 'password';
        tabStudent.className = activeClasses;
        tabAdmin.className = inactiveClasses;
        hint.innerHTML = 'Demo Student: <span class="font-semibold text-slate-600">Muhammad Irsyad Dany</span> (student@edulearn.test)';
    }
}
</script>

</body>
</html>
