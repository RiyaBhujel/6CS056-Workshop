
<x-layouts.app title="Register">

    <div class="mx-auto max-w-md">

        <div class="rounded-lg bg-white p-8 shadow-md">

            <h1 class="mb-6 text-center text-2xl font-bold text-gray-800">
                Create an Account
            </h1>

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <x-form-input
                    name="name"
                    label="Name"
                    :value="old('name')"
                    required
                />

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

                <x-form-input
                    name="password_confirmation"
                    label="Confirm Password"
                    type="password"
                    required
                />

                <button
                    type="submit"
                    class="mt-2 w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 cursor-pointer"
                >
                    Register
                </button>

            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?

                <a href="{{ route('login') }}"
                   class="font-medium text-blue-600 hover:underline">
                    Login here
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
