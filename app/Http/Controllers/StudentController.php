<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudentController extends Controller
{
    // Display all students
    public function index(): View
    {
        $students = Student::all();

        return view('students.index', compact('students'));
    }

    // Show create student form
    public function create(): View
    {
        return view('students.create');
    }

    // Save new student
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        Student::create($request->validated());

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    // Display a single student
    public function show(Student $student): View
    {
        return view('students.show', compact('student'));
    }

    // Show edit student form
    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    // Update student details
    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
