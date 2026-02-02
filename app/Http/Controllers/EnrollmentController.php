<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrolled_at' => 'required|date'
        ]);

        $student = Student::findOrFail($request->student_id);

        if ($student->courses()->where('course_id', $request->course_id)->exists()) {
             return back()->withErrors(['msg' => 'Student is already enrolled in this course.']);
        }

        $student->courses()->attach($request->course_id, ['enrolled_at' => $request->enrolled_at]);

        return redirect()->route('students.show', $student->id)
                         ->with('success', 'Student enrolled successfully.');
    }
}
