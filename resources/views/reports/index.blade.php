@extends('layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Student Enrollment Reports</h2>
        <button onclick="window.print()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Print Report
        </button>
    </div>

    <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Student Name</th>
                    <th class="py-3 px-6 text-left">Email</th>
                    <th class="py-3 px-6 text-left">Enrolled Courses</th>
                    <th class="py-3 px-6 text-left">Teacher</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($students as $student)
                    @if($student->courses->count() > 0)
                        @foreach($student->courses as $index => $course)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                @if($index == 0)
                                    <td class="py-3 px-6 text-left align-top" rowspan="{{ $student->courses->count() }}">
                                        <span class="font-bold">{{ $student->name }}</span>
                                    </td>
                                    <td class="py-3 px-6 text-left align-top" rowspan="{{ $student->courses->count() }}">
                                        {{ $student->email }}
                                    </td>
                                @endif
                                <td class="py-3 px-6 text-left">
                                    {{ $course->name }} <span class="text-xs text-gray-500">({{ $course->code }})</span>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    {{ $course->teacher->name ?? 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left font-bold">{{ $student->name }}</td>
                            <td class="py-3 px-6 text-left">{{ $student->email }}</td>
                            <td class="py-3 px-6 text-left text-red-500 italic" colspan="2">Not enrolled in any courses</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
