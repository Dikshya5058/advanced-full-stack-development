<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        return view('student.list');
    }

    public function data(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'page' => 'nullable|integer|min:1',
        ]);
        $search = trim($validated['search'] ?? '');
        $query = Student::query()->orderBy('id');

        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(fn ($students) => $students->whereLike('name', $term)
                ->orWhereLike('email', $term)
                ->orWhereLike('phone', $term));
        }

        $perPage = 5;
        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min($lastPage, (int) ($validated['page'] ?? 1));
        $students = $query->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
            'total' => $total,
            'per_page' => $perPage,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $student = Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function update(Request $request, Student $student)
    {

        $validated = $request->validate($this->rules($student));
        $student->update($validated);

        return redirect()->route('students.show', $student->id)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
