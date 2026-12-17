
<x-layouts.app title="Student Details">

    <h1 class="mb-6 text-2xl font-bold text-gray-800">
        Student Details
    </h1>

    <div class="rounded-lg bg-white p-6 shadow-md">

        <div class="space-y-4">

            <p class="text-gray-700">
                <strong class="text-gray-900">ID:</strong>
                {{ $student->id }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Name:</strong>
                {{ $student->name }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Email:</strong>
                {{ $student->email }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Phone:</strong>
                {{ $student->phone }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Address:</strong>
                {{ $student->address }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Date of Birth:</strong>
                {{ $student->date_of_birth?->format('d M Y') }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Age:</strong>
                {{ $student->age ?? 'Not available' }}
            </p>

        </div>

        <div class="mt-6 flex flex-wrap gap-3">

            <a href="{{ route('students.edit', $student) }}"
               class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-md bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>
