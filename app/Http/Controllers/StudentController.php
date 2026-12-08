<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private const PER_PAGE = 10;

    /**
     * Returns only the page. The students are loaded afterwards by JavaScript from data().
     */
    public function index()
    {
        return view('student.list');
    }

    /**
     * JSON endpoint for the Fetch code: search + manual pagination (count, skip, take).
     */
    public function data(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:100']);

        $term = trim((string) $request->query('search', ''));

        $query = Student::query();

        if ($term !== '') {
            // Escape LIKE wildcards so "%" and "_" are searched literally
            $escaped = addcslashes($term, '\\%_');
            $query->where(function ($q) use ($escaped) {
                $q->where('name', 'like', "%{$escaped}%")
                  ->orWhere('email', 'like', "%{$escaped}%");
            });
        }

        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));

        // Keep the requested page between 1 and the last page
        $page = min(max((int) $request->query('page', 1), 1), $lastPage);

        $students = $query
            ->orderBy('id') // stable order, so no row appears on two pages
            ->skip(($page - 1) * self::PER_PAGE)
            ->take(self::PER_PAGE)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json([
            'students'     => $students,
            'current_page' => $page,
            'last_page'    => $lastPage,
            'total'        => $total,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name'  => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone'         => 'required|string|max:20',
            'address'       => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}