@extends('layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Students</h2>
        <a href="{{ route('students.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add Student</a>
    </div>

    <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">ID</th>
                    <th class="py-3 px-6 text-left">Name</th>
                    <th class="py-3 px-6 text-left">Email</th>
                    <th class="py-3 px-6 text-left">Phone</th>
                    <th class="py-3 px-6 text-left">DOB</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($students as $student)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left whitespace-nowrap">{{ $student->id }}</td>
                        <td class="py-3 px-6 text-left">{{ $student->name }}</td>
                        <td class="py-3 px-6 text-left">{{ $student->email }}</td>
                        <td class="py-3 px-6 text-left">{{ $student->phone }}</td>
                        <td class="py-3 px-6 text-left">{{ $student->dob }}</td>
                        <td class="py-3 px-6 text-center flex justify-center pb-8 pt-4">
                            <a href="{{ route('students.show', $student->id) }}" class="text-green-500 hover:scale-110 mr-4">
                                View
                            </a>
                            <a href="{{ route('students.edit', $student->id) }}" class="text-blue-500 hover:scale-110 mr-4">
                                Edit
                            </a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:scale-110">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
