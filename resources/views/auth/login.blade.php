<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EduLearn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#4B399E] flex items-center justify-center p-4 sm:p-6">

<div class="w-full max-w-4xl bg-white rounded-[28px] shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-12">
    {{-- Left Panel: Deep Indigo Brand Panel with Coral Orange Accent --}}
    <div class="md:col-span-5 bg-[#4B399E] text-white p-8 lg:p-10 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3 mb-10">
                <span class="w-9 h-9 rounded-xl bg-[#F37037] flex items-center justify-center font-bold text-lg text-white">E</span>
                <span class="font-bold text-lg tracking-tight">EduLearn</span>
            </div>

            <h1 class="text-2xl font-bold leading-snug tracking-tight">
                Simple E-Learning Platform
            </h1>
            <p class="mt-3 text-sm text-white/75 leading-relaxed">
                Platform pembelajaran video terstruktur untuk Admin mengelola course &amp; lesson, serta Student mengakses materi belajar.
            </p>
        </div>

        <div class="mt-10 pt-6 border-t border-white/15 space-y-2 text-xs text-white/75">
            <p class="font-semibold text-white/90">Akun Demo</p>
            <div class="space-y-1">
                <p>Student: <span class="text-white">Muhammad Irsyad Dany</span></p>
                <p class="text-white/60">student@edulearn.test</p>
            </div>
            <div class="space-y-1 pt-1">
                <p>Admin: <span class="text-white">Hasna Nabila</span></p>
                <p class="text-white/60">admin@edulearn.test</p>
            </div>
        </div>
    </div>

    {{-- Right Panel: Clean Login Card (matched to reference) --}}
    <div class="md:col-span-7 p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
        <div class="max-w-sm w-full mx-auto">
            <div class="mb-6">
                <h2 class="text-[22px] font-bold text-slate-900 tracking-tight">Sign in to your account</h2>
                <p class="text-xs text-slate-500 mt-1">Access is separated automatically by your Admin or Student role.</p>
            </div>

            {{-- Segmented Demo Role Toggle --}}
            <div class="grid grid-cols-2 p-1 rounded-2xl bg-[#F4F5F9] mb-6" role="tablist" aria-label="Demo Account Switcher">
                <button type="button" id="tab-student" onclick="selectDemoRole('student')"
                        class="py-2.5 px-4 rounded-xl text-xs font-semibold transition cursor-pointer bg-white text-[#4B399E] shadow-sm">
                    Student Demo
                </button>
                <button type="button" id="tab-admin" onclick="selectDemoRole('admin')"
                        class="py-2.5 px-4 rounded-xl text-xs font-medium transition cursor-pointer text-slate-500 hover:text-slate-700">
                    Admin Demo
                </button>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'student@edulearn.test') }}" required autofocus
                           placeholder="nama@edulearn.test"
                           class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm text-slate-700 transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" value="password" required
                           placeholder="••••••••••••"
                           class="w-full px-4 py-3 rounded-xl bg-[#F4F5F9] border border-transparent focus:border-[#4B399E] focus:bg-white focus:outline-none text-sm text-slate-700 transition">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3.5 rounded-xl bg-[#F37037] hover:bg-[#E05C24] text-white font-semibold text-sm shadow-md shadow-[#F37037]/25 transition cursor-pointer">
                        Sign In to EduLearn
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function selectDemoRole(role) {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const tabStudent = document.getElementById('tab-student');
    const tabAdmin = document.getElementById('tab-admin');

    const activeClasses = ['bg-white', 'text-[#4B399E]', 'shadow-sm', 'font-semibold'];
    const inactiveClasses = ['text-slate-500', 'hover:text-slate-700', 'font-medium'];

    if (role === 'admin') {
        emailInput.value = 'admin@edulearn.test';
        passwordInput.value = 'password';
        tabAdmin.classList.add(...activeClasses);
        tabAdmin.classList.remove(...inactiveClasses);
        tabStudent.classList.remove(...activeClasses);
        tabStudent.classList.add(...inactiveClasses);
    } else {
        emailInput.value = 'student@edulearn.test';
        passwordInput.value = 'password';
        tabStudent.classList.add(...activeClasses);
        tabStudent.classList.remove(...inactiveClasses);
        tabAdmin.classList.remove(...activeClasses);
        tabAdmin.classList.add(...inactiveClasses);
    }
}

@if(old('email') === 'admin@edulearn.test')
    selectDemoRole('admin');
@endif
</script>

</body>
</html>
