
<nav class="bg-blue-900 px-4 py-5 text-white shadow-md">

    <!-- Centered Website Name -->
    <div class="mb-5 text-center">
        <a href="{{ url('/') }}"
           class="text-3xl font-bold tracking-wide hover:text-blue-200 transition-colors">
            Training Institute
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex flex-col items-center justify-center gap-3 md:flex-row md:gap-6">

        <a href="{{ route('students.index') }}"
           class="rounded-lg px-5 py-2 font-medium transition-colors duration-200
           {{ request()->routeIs('students.*')
               ? 'bg-white text-blue-900 shadow-sm'
               : 'text-white hover:bg-blue-700 hover:text-yellow-300' }}">
            Students
        </a>

        <a href="{{ route('courses.index') }}"
           class="rounded-lg px-5 py-2 font-medium transition-colors duration-200
           {{ request()->routeIs('courses.*')
               ? 'bg-white text-blue-900 shadow-sm'
               : 'text-white hover:bg-blue-700 hover:text-yellow-300' }}">
            Courses
        </a>

        @guest

            <a href="{{ route('register') }}"
               class="rounded-lg px-5 py-2 font-medium transition-colors duration-200
               {{ request()->routeIs('register')
                   ? 'bg-white text-blue-900 shadow-sm'
                   : 'text-white hover:bg-blue-700 hover:text-yellow-300' }}">
                Register
            </a>

            <a href="{{ route('login') }}"
               class="rounded-lg px-5 py-2 font-medium transition-colors duration-200
               {{ request()->routeIs('login')
                   ? 'bg-white text-blue-900 shadow-sm'
                   : 'text-white hover:bg-blue-700 hover:text-yellow-300' }}">
                Login
            </a>

        @endguest

        @auth

            <!-- Logged-in User -->
            <span class="rounded-lg bg-blue-800 px-4 py-2 text-sm text-blue-100">
                Logged in as
                <strong class="text-white">{{ auth()->user()->name }}</strong>
                {{ auth()->user()->isAdmin() ? '(admin)' : '' }}
            </span>

            <!-- Logout Button -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2 font-semibold text-white shadow-sm transition-colors duration-200 hover:bg-red-700 cursor-pointer">
                    Log Out
                </button>
            </form>

        @endauth

    </div>

</nav>
