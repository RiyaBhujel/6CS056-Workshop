
<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>

    <div class="navbar">

        <div>
            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>

            @auth
                {{-- Links for logged-in users --}}

                {{-- Display logged-in user --}}
                Logged in as {{ auth()->user()->name }}
                {{ auth()->user()->isAdmin() ? '(admin)' : '' }}

                {{-- Logout form --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Log Out</button>
                </form>

            @endauth

            @guest
                {{-- Links for guests --}}

                <a href="{{ route('register') }}">Register</a>

                <a href="{{ route('login') }}">Login</a>

            @endguest

        </div>
</nav>
