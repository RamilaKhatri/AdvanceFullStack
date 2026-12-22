<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register | Student &amp; Course Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 font-sans text-sm text-gray-800 antialiased">
<div class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-6">
    <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 flex items-center gap-3">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-blue-600 text-white shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H20v14.5a1.5 1.5 0 0 1-1.5 1.5H6.5A2.5 2.5 0 0 0 4 22z"/><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/></svg>
            </span>
            <span class="flex min-w-0 flex-col">
                <strong class="text-base font-extrabold tracking-wide text-gray-900">SCM</strong>
                <small class="mt-0.5 text-[11px] leading-tight text-gray-500">Student &amp; Course Management</small>
            </span>
        </div>

        <div class="mb-5">
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Create your account</h1>
            <p class="mt-1.5 text-sm text-gray-500">Register to start managing your own courses.</p>
        </div>

        @include('partials.errors')

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-xs font-bold text-gray-700">Full Name <span class="text-red-600">*</span></label>
                <input type="text" id="name" name="name" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('name') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('name') }}" placeholder="e.g. Jane Doe" required autofocus>
                @error('name')
                    <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-xs font-bold text-gray-700">Email Address <span class="text-red-600">*</span></label>
                <input type="email" id="email" name="email" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('email') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('email') }}" placeholder="you@example.com" required>
                @error('email')
                    <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-bold text-gray-700">Password <span class="text-red-600">*</span></label>
                <div class="password-field relative flex">
                    <input type="password" id="password" name="password" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 pr-11 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('password') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" placeholder="At least 8 characters" required>
                    <button type="button" class="password-toggle absolute right-1.5 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500" data-password-toggle aria-label="Show password" aria-pressed="false">
                        <svg class="icon-eye h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="icon-eye-off hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>
                    </button>
                </div>
                @error('password')
                    <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                @enderror
                <span class="mt-1 block text-xs text-gray-500">Use at least 8 characters.</span>
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-xs font-bold text-gray-700">Confirm Password <span class="text-red-600">*</span></label>
                <div class="password-field relative flex">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 pr-11 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" placeholder="Re-enter your password" required>
                    <button type="button" class="password-toggle absolute right-1.5 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500" data-password-toggle aria-label="Show password" aria-pressed="false">
                        <svg class="icon-eye h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="icon-eye-off hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>
                    </button>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Create Account</button>
            </div>
        </form>

        <p class="mt-5 text-center text-sm text-gray-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline focus:outline-none focus:ring-2 focus:ring-blue-500">Log in</a>
        </p>
    </div>
</div>
<script>
    (function () {
        var toggles = document.querySelectorAll('[data-password-toggle]');

        toggles.forEach(function (button) {
            var input = button.closest('.password-field')?.querySelector('input');

            if (!input) {
                return;
            }

            button.addEventListener('click', function () {
                var show = input.type === 'password';

                input.type = show ? 'text' : 'password';
                button.classList.toggle('is-visible', show);
                button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                button.setAttribute('aria-pressed', show ? 'true' : 'false');
            });
        });
    })();
</script>
</body>
</html>
