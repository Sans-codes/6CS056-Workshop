<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')
            <x-courses.form :course="$course" />

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="btn btn-primary w-full sm:w-auto">Update Course</button>
                <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary w-full sm:w-auto">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
