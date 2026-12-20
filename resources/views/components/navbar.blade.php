@php
    $coursesActive = request()->routeIs('courses.*');
    $studentsActive = request()->routeIs('students.*');
    $registerActive = request()->routeIs('register');
    $loginActive = request()->routeIs('login');
@endphp

<nav {{ $attributes->merge(['class' => 'hidden w-full items-center gap-1 rounded-xl bg-brand-950 p-1.5 text-sm font-semibold text-slate-200 shadow-sm ring-1 ring-inset ring-white/10 lg:flex lg:w-auto', 'aria-label' => 'Main navigation']) }}>
    @auth
        <a href="{{ route('courses.index') }}" @class([
            'rounded-lg px-3.5 py-2 transition-colors duration-150',
            'active bg-white/10 text-white shadow-sm ring-1 ring-inset ring-white/10' => $coursesActive,
            'text-slate-300 hover:bg-white/5 hover:text-white' => ! $coursesActive,
        ]) @if ($coursesActive) aria-current="page" @endif>
            Courses
        </a>
        <a href="{{ route('students.index') }}" @class([
            'rounded-lg px-3.5 py-2 transition-colors duration-150',
            'active bg-white/10 text-white shadow-sm ring-1 ring-inset ring-white/10' => $studentsActive,
            'text-slate-300 hover:bg-white/5 hover:text-white' => ! $studentsActive,
        ]) @if ($studentsActive) aria-current="page" @endif>
            Students
        </a>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="rounded-lg px-3.5 py-2 text-slate-300 transition-colors duration-150 hover:bg-rose-500/15 hover:text-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40">
                Log Out
            </button>
        </form>
    @endauth

    @guest
        <a href="{{ route('register') }}" @class([
            'rounded-lg px-3.5 py-2 transition-colors duration-150',
            'active bg-white/10 text-white shadow-sm ring-1 ring-inset ring-white/10' => $registerActive,
            'text-slate-300 hover:bg-white/5 hover:text-white' => ! $registerActive,
        ]) @if ($registerActive) aria-current="page" @endif>
            Register
        </a>
        <a href="{{ route('login') }}" @class([
            'rounded-lg px-3.5 py-2 transition-colors duration-150',
            'active bg-white/10 text-white shadow-sm ring-1 ring-inset ring-white/10' => $loginActive,
            'text-slate-300 hover:bg-white/5 hover:text-white' => ! $loginActive,
        ]) @if ($loginActive) aria-current="page" @endif>
            Login
        </a>
    @endguest
</nav>

<div class="w-full lg:hidden">
    <div class="flex justify-end">
        <button type="button" id="mobile-nav-toggle" aria-controls="mobile-navigation" aria-expanded="false"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-brand-200 hover:text-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
            <span class="sr-only">Toggle navigation</span>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            Menu
        </button>
    </div>

    <div id="mobile-navigation" class="hidden mt-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/5">
        @auth
            <a href="{{ route('courses.index') }}" @class([
                'block rounded-xl px-4 py-3 text-sm font-semibold transition-colors',
                'active bg-brand-50 text-brand-800' => $coursesActive,
                'text-slate-600 hover:bg-slate-50' => ! $coursesActive,
            ])>Courses</a>
            <a href="{{ route('students.index') }}" @class([
                'block rounded-xl px-4 py-3 text-sm font-semibold transition-colors',
                'active bg-brand-50 text-brand-800' => $studentsActive,
                'text-slate-600 hover:bg-slate-50' => ! $studentsActive,
            ])>Students</a>
            <form method="POST" action="{{ route('logout') }}" class="m-0 mt-1 border-t border-slate-100 pt-1">
                @csrf
                <button type="submit" class="block w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-rose-600 transition-colors hover:bg-rose-50">
                    Log Out
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}" @class([
                'block rounded-xl px-4 py-3 text-sm font-semibold transition-colors',
                'active bg-brand-50 text-brand-800' => $registerActive,
                'text-slate-600 hover:bg-slate-50' => ! $registerActive,
            ])>Register</a>
            <a href="{{ route('login') }}" @class([
                'block rounded-xl px-4 py-3 text-sm font-semibold transition-colors',
                'active bg-brand-50 text-brand-800' => $loginActive,
                'text-slate-600 hover:bg-slate-50' => ! $loginActive,
            ])>Login</a>
        @endguest
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const toggle = document.getElementById('mobile-nav-toggle');
        const menu = document.getElementById('mobile-navigation');

        if (!toggle || !menu) {
            return;
        }

        function closeMenu() {
            menu.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', function () {
            const isHidden = menu.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', String(!isHidden));
        });

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('click', function (event) {
            if (!menu.contains(event.target) && !toggle.contains(event.target)) {
                closeMenu();
            }
        });
    }());
</script>
@endpush
