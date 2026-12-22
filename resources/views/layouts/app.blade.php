<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Student &amp; Course Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 font-sans text-sm text-gray-800 antialiased">
<div class="flex min-h-screen w-full">
    <div class="sidebar-overlay invisible fixed inset-0 z-40 bg-gray-900/50 opacity-0 transition-opacity min-[981px]:hidden" data-sidebar-close></div>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex h-screen w-72 max-w-[86vw] shrink-0 -translate-x-full flex-col overflow-y-auto bg-gray-900 px-4 py-6 text-gray-100 shadow-xl transition-transform duration-200 min-[981px]:static min-[981px]:z-auto min-[981px]:w-60 min-[981px]:translate-x-0 min-[981px]:shadow-none">
        <div class="flex items-center justify-between gap-2 px-2 pb-8">
            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-blue-600 text-white shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H20v14.5a1.5 1.5 0 0 1-1.5 1.5H6.5A2.5 2.5 0 0 0 4 22z"/><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/></svg>
                </span>
                <span class="flex min-w-0 flex-col">
                    <strong class="text-base font-extrabold tracking-wide text-white">SCM</strong>
                    <small class="mt-0.5 text-[11px] leading-tight text-gray-300">Student &amp; Course Management</small>
                </span>
            </a>
            <button class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-gray-700 text-gray-200 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-400 min-[981px]:hidden" type="button" data-sidebar-close aria-label="Close menu">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6l-12 12"/></svg>
            </button>
        </div>

        <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Main Menu</p>
        <nav class="flex flex-col gap-1.5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-blue-400 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('courses.index') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-blue-400 {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <span>Courses</span>
            </a>
            <a href="{{ route('students.index') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-blue-400 {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Students</span>
            </a>
        </nav>

        <div class="mt-auto border-t border-gray-800 pt-5">
            <div class="flex items-center gap-3 px-2">
                <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-green-400 ring-4 ring-green-400/20"></span>
                <div>
                    <strong class="block text-xs font-bold text-white">System Online</strong>
                    <small class="mt-0.5 block text-[11px] text-gray-400">All services operational</small>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-30 flex flex-wrap items-center justify-between gap-3 border-b border-gray-800 bg-gray-900 px-4 py-3.5 text-white sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button class="grid h-10 w-10 shrink-0 place-items-center rounded-lg border border-gray-700 text-gray-100 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-400 min-[981px]:hidden" type="button" data-sidebar-open aria-label="Open menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-gray-400">Student &amp; Course Management</p>
                    <h2 class="truncate text-lg font-extrabold leading-tight text-white sm:text-xl">@yield('page_heading', 'Dashboard')</h2>
                </div>
            </div>
            <div class="flex items-center gap-3 sm:gap-4">
                <x-navbar />
            </div>
        </header>

        <main class="w-full flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-7xl">
                @if(session('success'))
                    <div class="mb-6 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800" role="status">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700" role="alert">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <footer class="flex flex-wrap items-center justify-center gap-2 border-t border-gray-200 bg-gray-50 px-4 py-4 text-center text-xs text-gray-500 sm:px-6 lg:px-8">
            <span>&copy; {{ date('Y') }} Student &amp; Course Management</span>
            <span class="hidden sm:inline">&middot;</span>
            <span>Professional Admin Dashboard</span>
        </footer>
    </div>
</div>

<script>
    (function () {
        var sidebar = document.getElementById('sidebar');
        var openBtn = document.querySelector('[data-sidebar-open]');
        var closeTargets = document.querySelectorAll('[data-sidebar-close]');
        function open() { sidebar.classList.add('open'); document.body.classList.add('sidebar-open'); }
        function close() { sidebar.classList.remove('open'); document.body.classList.remove('sidebar-open'); }
        if (openBtn) openBtn.addEventListener('click', open);
        closeTargets.forEach(function (el) { el.addEventListener('click', close); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
        window.addEventListener('resize', function () { if (window.innerWidth > 980) close(); });
    })();
</script>
@stack('scripts')
</body>
</html>
