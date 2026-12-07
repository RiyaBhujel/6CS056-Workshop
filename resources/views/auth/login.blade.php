
<x-layouts.app>
    <h1>Login</h1>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <x-form-input
            name="email"
            label="Email"
            type="email"
            :value="old('email')"
            required
        />

        <x-form-input
            name="password"
            label="Password"
            type="password"
            required
        />

        <button type="submit" class="btn">
            Login
        </button>
    </form>

    <p>
        Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>
</x-layouts.app>
