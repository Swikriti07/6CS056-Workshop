<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{

    public function index()
    {
        // Return only the Blade view.
        // Student records will load using Fetch API.

        return view('student.list');
    }



    public function data(Request $request)
    {
        // Get search keyword
        $search = trim($request->input('search', ''));

        // Get requested page
        $page = max(1, (int) $request->input('page', 1));

        // Number of students per page
        $perPage = 10;


        // Create student query
        $query = Student::query();


        // Search by name, email or phone
        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('email', 'LIKE', '%' . $search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $search . '%');

            });

        }


        // Get total matching students
        $totalStudents = $query->count();


        // Calculate last page
        $lastPage = max(
            1,
            (int) ceil($totalStudents / $perPage)
        );


        // Ensure requested page is valid
        $page = min($page, $lastPage);


        // Retrieve students for current page
        $students = $query
            ->orderBy('id', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();


        // Return JSON response
        return response()->json([

            'students' => $students,

            'current_page' => $page,

            'last_page' => $lastPage,

            'total' => $totalStudents,

            'per_page' => $perPage

        ]);
    }


    public function create()
    {
        return view('student.create');
    }



    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                "Student {$student->name} created successfully!"
            );
    }


    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student
        ]);
    }



    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student
        ]);
    }



    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }



    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }



    private function rules(?Student $student = null): array
    {
        return [

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id)
            ],

            'phone' => [
                'required',
                'string',
                'max:20'
            ],

            'address' => [
                'nullable',
                'string',
                'max:500'
            ],

            'date_of_birth' => [
                'nullable',
                'date'
            ],

        ];
    }
}
