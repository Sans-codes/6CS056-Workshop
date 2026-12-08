<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = $user->isAdmin()
            ? Course::latest()->orderByDesc('id')->get()
            : $user->courses()->latest()->orderByDesc('id')->get();

        return view('course.list', ['courses' => $courses]);
    }

    /**
     * JSON search used by the Fetch code on the course list page.
     * Same visibility rules as index(): admins see all courses, normal users only their own.
     */
    public function search(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:100']);

        $user = $request->user();
        $term = trim((string) $request->query('search', ''));

        // Authorization is decided by the query itself, so a normal user can never reach another user's rows
        $query = $user->isAdmin() ? Course::query() : $user->courses();

        if ($term !== '') {
            // Escape LIKE wildcards so "%" and "_" are searched literally
            $escaped = addcslashes($term, '\\%_');
            $query->where('name', 'like', "%{$escaped}%");
        }

        $courses = $query
            ->latest()
            ->orderByDesc('id')
            ->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active']);

        return response()->json(['courses' => $courses]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        // The owner comes from the logged-in user, never from the browser
        $course = $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'duration'    => 'required|integer|min:1|max:104',
            'fee'         => 'required|numeric|min:0|max:999999.99',
            'difficulty'  => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active'   => 'required|boolean',
        ];
    }
}