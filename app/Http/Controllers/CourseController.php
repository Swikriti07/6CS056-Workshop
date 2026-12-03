<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', compact('courses'));
    }

    // Display create form
    public function create()
    {
        return view('course.create');
    }

    // Store new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration'    => ['required', 'integer', 'min:1'],
            'fee'         => ['required', 'numeric', 'min:0'],
            'difficulty'  => ['required', 'in:Easy,Medium,Hard'],
            'is_active'   => ['boolean'],
        ]);

        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created.');
    }

    // Display one course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    // Display edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration'    => ['required', 'integer', 'min:1'],
            'fee'         => ['required', 'numeric', 'min:0'],
            'difficulty'  => ['required', 'in:Easy,Medium,Hard'],
            'is_active'   => ['boolean'],
        ]);

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated.');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted.');
    }

    // Search courses using Fetch API
    public function search(Request $request)
    {
        // Get search term
        $search = $request->input('search', '');

        // Get logged-in user
        $user = $request->user();

        // Admin can search all courses
        if ($user->role === 'admin') {

            $query = Course::query();

        } else {

            // Normal users can search only their own courses
            $query = $user->courses();

        }

        // Search by course name
        $query->where('name', 'LIKE', '%' . $search . '%');

        // Return matching courses as JSON
        $courses = $query->latest()->get();

        return response()->json($courses);
    }
}
