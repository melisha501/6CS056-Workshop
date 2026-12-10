<nav {{ $attributes->merge(['class' => 'site-nav', 'aria-label' => 'Main navigation']) }}>
    @auth
        <a href="{{ route('courses.index') }}" @class(['active' => request()->routeIs('courses.*')])>
            Courses
        </a>
        <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*')])>
            Students
        </a>
        <form method="POST" action="{{ route('logout') }}" class="nav-form">
            @csrf
            <button type="submit" class="nav-button">Log Out</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('register') }}" @class(['active' => request()->routeIs('register')])>
            Register
        </a>
        <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>
            Login
        </a>
    @endguest
</nav>
