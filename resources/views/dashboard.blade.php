<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <a href="{{ route('students.index') }}" class="block p-6 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition">
                            <h4 class="text-xl font-bold text-blue-800 mb-2">Manage Students</h4>
                            <p class="text-blue-600">View, add, edit, and delete student records.</p>
                        </a>

                        <a href="{{ route('teachers.index') }}" class="block p-6 bg-indigo-50 border border-indigo-200 rounded-lg hover:bg-indigo-100 transition">
                            <h4 class="text-xl font-bold text-indigo-800 mb-2">Manage Teachers</h4>
                            <p class="text-indigo-600">Handle teacher profiles and assignments.</p>
                        </a>

                        <a href="{{ route('courses.index') }}" class="block p-6 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition">
                            <h4 class="text-xl font-bold text-purple-800 mb-2">Manage Courses</h4>
                            <p class="text-purple-600">Create and update course information.</p>
                        </a>

                        <a href="{{ route('enrollments.create') }}" class="block p-6 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition">
                            <h4 class="text-xl font-bold text-green-800 mb-2">Enroll Student</h4>
                            <p class="text-green-600">Register students into courses.</p>
                        </a>

                        <a href="{{ route('reports.index') }}" class="block p-6 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition">
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Reports</h4>
                            <p class="text-gray-600">View enrollment summaries and reports.</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
