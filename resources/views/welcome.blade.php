@extends('layout')

@section('content')
    <div class="text-center mt-20">
        <h1 class="text-4xl font-bold text-gray-800 mb-6">Student Course Enrollment System</h1>
        <p class="text-gray-600 text-lg mb-8">Manage students, teachers, courses and enrollments efficiently.</p>

        <div class="flex justify-center space-x-4">
            <a href="{{ route('students.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform transition hover:scale-105">
                Manage Students
            </a>
            <a href="{{ route('teachers.index') }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform transition hover:scale-105">
                Manage Teachers
            </a>
            <a href="{{ route('courses.index') }}" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform transition hover:scale-105">
                Manage Courses
            </a>
            <a href="{{ route('enrollments.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform transition hover:scale-105">
                Enroll Student
            </a>
            <a href="{{ route('reports.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform transition hover:scale-105">
                Reports
            </a>
        </div>
    </div>
@endsection
