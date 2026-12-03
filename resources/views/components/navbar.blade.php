<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>
<nav>
    <div class="navbar">

    <div>
        <a href="{{ route('students.index') }}"
           class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        {{-- Website brand --}}
        <a href="{{ url('/') }}">
            <strong>Training Institute</strong>
        </a>

        <a href="{{ route('courses.index') }}"
           class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>
        @auth
            {{-- Links for logged-in users --}}

            <a href="{{ route('courses.index') }}">Courses</a>

            <a href="{{ route('students.index') }}">Students</a>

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