<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses.
    public function index(Request $request)
    {
        $user = $request->user();

        // Admins can view all courses.
        // Normal users can view only their own courses.
        $courses = $user->role === 'admin'
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    // Search courses using Fetch API.
    public function search(Request $request)
    {
        $search = $request->input('search', '');

        $user = $request->user();

        // Select courses based on user role.
        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // Search by course name.
        $courses = $query
            ->where('name', 'like', '%' . $search . '%')
            ->latest()
            ->get();

        // Return matching courses as JSON.
        return response()->json(
            $courses->map(function ($course) {
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                    'duration' => $course->duration,
                    'fee' => $course->fee,
                    'difficulty' => $course->difficulty,
                    'is_active' => $course->is_active,

                    'show_url' => route('courses.show', $course),
                    'edit_url' => route('courses.edit', $course),
                    'delete_url' => route('courses.destroy', $course),
                ];
            })
        );
    }

    // Show course creation form.
    public function create()
    {
        return view('course.create');
    }

    // Store a new course.
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Display a specific course.
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    // Show course edit form.
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    // Update an existing course.
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete a course.
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Validation rules for courses.
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard']),
            ],
            'is_active' => 'boolean',
        ];
    }
}