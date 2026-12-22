<nav class="hidden items-center gap-1 md:flex" aria-label="Primary navigation">
    @auth
        <a href="{{ route('dashboard') }}" class="whitespace-nowrap rounded-full px-3.5 py-2 text-sm font-semibold transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
            Dashboard
        </a>
        <a href="{{ route('courses.index') }}" class="whitespace-nowrap rounded-full px-3.5 py-2 text-sm font-semibold transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
            Courses
        </a>
        <a href="{{ route('students.index') }}" class="whitespace-nowrap rounded-full px-3.5 py-2 text-sm font-semibold transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
            Students
        </a>
    @else
        <a href="{{ route('register') }}" class="whitespace-nowrap rounded-full px-3.5 py-2 text-sm font-semibold transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
            Register
        </a>
        <a href="{{ route('login') }}" class="whitespace-nowrap rounded-full px-3.5 py-2 text-sm font-semibold transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
            Login
        </a>
    @endauth
</nav>

@auth
    <div class="hidden items-center gap-2.5 sm:flex">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-blue-600 text-sm font-bold text-white">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
        <div class="hidden lg:block">
            <strong class="block text-xs font-bold leading-tight text-white">{{ auth()->user()->name }}</strong>
            <small class="mt-0.5 block text-[11px] text-gray-400">{{ auth()->user()->isAdmin() ? 'Administrator' : 'User' }}</small>
        </div>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="m-0">
        @csrf
        <button type="submit" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold text-white transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-blue-400">Logout</button>
    </form>
@endauth
