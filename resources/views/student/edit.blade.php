<x-layouts.app title="Edit Student">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <x-students.form :student="$student" />

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="btn btn-primary w-full sm:w-auto">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="btn btn-secondary w-full sm:w-auto">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
