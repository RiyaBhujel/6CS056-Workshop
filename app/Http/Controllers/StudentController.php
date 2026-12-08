<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display the student list page.
    public function index()
    {
        return view('student.list');
    }

    // Fetch students with search and pagination.
    public function data(Request $request)
    {
        $search = $request->input('search', '');

        $perPage = 5;

        // Search students by name.
        $query = Student::query()
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('id', 'desc');

        // Get the total number of pages.
        $total = (clone $query)->count();

        $lastPage = max(1, (int) ceil($total / $perPage));

        // Get the requested page.
        $page = max(1, min(
            (int) $request->input('page', 1),
            $lastPage
        ));

        // Fetch students for the current page.
        $students = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return student data as JSON.
        return response()->json([
            'students' => $students->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'phone' => $student->phone,
                    'address' => $student->address,
                    'date_of_birth' => $student->date_of_birth,

                    'show_url' => route('students.show', $student),
                    'edit_url' => route('students.edit', $student),
                    'delete_url' => route('students.destroy', $student),
                ];
            }),

            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // Show student creation form.
    public function create()
    {
        return view('student.create');
    }

    // Store a new student.
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display a specific student.
    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student
        ]);
    }

    // Show student edit form.
    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student
        ]);
    }

    // Update an existing student.
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete a student.
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Validation rules.
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',

            'address' => 'nullable|string|max:500',

            'date_of_birth' => 'nullable|date',
        ];
    }
}