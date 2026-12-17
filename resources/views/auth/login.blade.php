
<x-layouts.app title="Login">

    <div class="mx-auto max-w-md">

        <div class="rounded-lg bg-white p-8 shadow-md">

            <h1 class="mb-6 text-center text-2xl font-bold text-gray-800">
                Login
            </h1>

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

                <button
                    type="submit"
                    class="mt-2 w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 cursor-pointer"
                >
                    Login
                </button>

            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Don't have an account?

                <a href="{{ route('register') }}"
                   class="font-medium text-blue-600 hover:underline">
                    Register here
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
