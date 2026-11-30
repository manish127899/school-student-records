<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('admission_no', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class_name')) {
            $query->where('class_name', $request->class_name);
        }

        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'admission_no' => [
                'required',
                'string',
                'min:3',
                'max:20',
                'regex:/^[A-Za-z0-9-]+$/',
                'unique:students,admission_no',
            ],
            'name' => 'required|string|min:3|max:100',
            'class_name' => 'required|integer|min:1|max:12',
            'section' => 'required|in:A,B,C,D,E',
            'date_of_birth' => 'required|date|before:today',
            'guardian_name' => 'required|string|min:3|max:100',
            'guardian_contact' => [
                'required',
                'string',
                'max:15',
                'regex:/^[0-9+\-\s]{10,15}$/',
            ],
            'status' => 'required|in:active,inactive,transferred,passed_out',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'admission_no' => [
                'required',
                'string',
                'min:3',
                'max:20',
                'regex:/^[A-Za-z0-9-]+$/',
                'unique:students,admission_no,' . $student->id,
            ],
            'name' => 'required|string|min:3|max:100',
            'class_name' => 'required|integer|min:1|max:12',
            'section' => 'required|in:A,B,C,D,E',
            'date_of_birth' => 'required|date|before:today',
            'guardian_name' => 'required|string|min:3|max:100',
            'guardian_contact' => [
                'required',
                'string',
                'max:15',
                'regex:/^[0-9+\-\s]{10,15}$/',
            ],
            'status' => 'required|in:active,inactive,transferred,passed_out',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
