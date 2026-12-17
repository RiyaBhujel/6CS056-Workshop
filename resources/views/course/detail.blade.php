
<x-layouts.app title="Course Details">

    <h1 class="mb-6 text-2xl font-bold text-gray-800">
        Course Details
    </h1>

    <div class="rounded-lg bg-white p-6 shadow-md">

        <div class="space-y-4">

            <p class="text-gray-700">
                <strong class="text-gray-900">ID:</strong>
                {{ $course->id }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Name:</strong>
                {{ $course->name }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Description:</strong>
                {{ $course->description }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Duration:</strong>
                {{ $course->duration }} weeks
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Fee:</strong>
                {{ number_format($course->fee, 2) }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Difficulty:</strong>
                {{ $course->difficulty }}
            </p>

            <p class="text-gray-700">
                <strong class="text-gray-900">Active:</strong>
                {{ $course->is_active ? 'Yes' : 'No' }}
            </p>

        </div>

        <div class="mt-6 flex flex-wrap gap-3">

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-md bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>
