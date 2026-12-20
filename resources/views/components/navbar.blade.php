<nav {{ $attributes->merge(['class' => 'flex w-full flex-wrap items-center gap-2 rounded-xl bg-slate-900 px-3 py-2 text-sm font-semibold text-white shadow-sm md:w-auto md:gap-1', 'aria-label' => 'Main navigation']) }}>
    @auth
        <a href="{{ route('courses.index') }}" @class([
            'rounded-lg px-3 py-2 text-slate-200 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/30',
            'active' => request()->routeIs('courses.*'),
            'bg-white/10 text-white' => request()->routeIs('courses.*'),
        ])>
            Courses
        </a>
        <a href="{{ route('students.index') }}" @class([
            'rounded-lg px-3 py-2 text-slate-200 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/30',
            'active' => request()->routeIs('students.*'),
            'bg-white/10 text-white' => request()->routeIs('students.*'),
        ])>
            Students
        </a>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="rounded-lg px-3 py-2 text-slate-200 transition hover:bg-red-500/15 hover:text-red-100 focus:outline-none focus:ring-2 focus:ring-white/30">
                Log Out
            </button>
        </form>
    @endauth

    @guest
        <a href="{{ route('register') }}" @class([
            'rounded-lg px-3 py-2 text-slate-200 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/30',
            'active' => request()->routeIs('register'),
            'bg-white/10 text-white' => request()->routeIs('register'),
        ])>
            Register
        </a>
        <a href="{{ route('login') }}" @class([
            'rounded-lg px-3 py-2 text-slate-200 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/30',
            'active' => request()->routeIs('login'),
            'bg-white/10 text-white' => request()->routeIs('login'),
        ])>
            Login
        </a>
    @endguest
</nav>
