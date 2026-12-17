<x-layouts.app title="Create Student">

    <h1 class="mb-6 text-2xl font-bold text-gray-800">
        Create Student
    </h1>

    <div class="rounded-lg bg-white p-6 shadow-md">

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="mt-6 flex items-center gap-3">

                <button type="submit"
                        class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 cursor-pointer">
                    Create Student
                </button>

                <a href="{{ route('students.index') }}"
                   class="rounded-md bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>