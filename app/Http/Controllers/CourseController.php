<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display courses
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::latest()->get();
        } else {
            $courses = $request->user()->courses()->latest()->get();
        }

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    // Search courses
    public function search(Request $request)
    {
        $search = $request->input('search', '');

        if ($request->user()->role === 'admin') {
            $courses = Course::query();
        } else {
            $courses = $request->user()->courses();
        }

        $courses = $courses
            ->where('name', 'LIKE', "%{$search}%")
            ->latest()
            ->get();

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
    }    // Display create form
    public function create()
    {
        return view('course.create');
    }

    // Save a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Automatically assigns the logged-in user as owner
        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Display one course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    // Display edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    // Update a course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete a course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Validation rules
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
            'is_active' => 'sometimes|boolean',
        ];
    }
}
