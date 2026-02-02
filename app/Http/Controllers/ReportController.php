<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $students = Student::with(['courses.teacher'])->get();
        return view('reports.index', compact('students'));
    }
}
