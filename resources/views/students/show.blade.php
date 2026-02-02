@extends('layout')

@section('content')
    <div class="bg-white p-6 rounded shadow-md mb-6">
        <h2 class="text-3xl font-bold mb-6">Student Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600">Name</p>
                <p class="font-bold">{{ $student->name }}</p>
            </div>
            <div>
                <p class="text-gray-600">Email</p>
                <p class="font-bold">{{ $student->email }}</p>
            </div>
            <div>
                <p class="text-gray-600">Phone</p>
                <p class="font-bold">{{ $student->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-gray-600">Date of Birth</p>
                <p class="font-bold">{{ $student->dob ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow-md">
        <h3 class="text-2xl font-bold mb-4">Enrolled Courses</h3>
        @if ($student->courses->isEmpty())
            <p>No courses enrolled.</p>
        @else
            <table class="min-w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">Course Name</th>
                        <th class="py-3 px-6 text-left">Code</th>
                        <th class="py-3 px-6 text-left">Teacher</th>
                        <th class="py-3 px-6 text-left">Enrolled At</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    @foreach ($student->courses as $course)
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left">{{ $course->name }}</td>
                            <td class="py-3 px-6 text-left">{{ $course->code }}</td>
                            <td class="py-3 px-6 text-left">{{ $course->teacher->name ?? 'None' }}</td>
                            <td class="py-3 px-6 text-left">{{ $course->pivot->enrolled_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <div class="mt-6">
             <a href="{{ route('students.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Back to List</a>
        </div>
    </div>
@endsection
