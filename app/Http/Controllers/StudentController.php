<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index()
    {
        $students = Student::all();
        
        // Count present and absent students
        $presentCount = Student::where('status', 'present')->count();
        $absentCount = Student::where('status', 'absent')->count();
        
        return view('students.index', compact('students', 'presentCount', 'absentCount'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        // Custom validation messages
        $messages = [
            'name.required' => '⚠️ Student name is required!',
            'name.string' => '⚠️ Name must be a valid text!',
            'name.max' => '⚠️ Name cannot exceed 255 characters!',
            'name.min' => '⚠️ Name must be at least 2 characters!',
            'email.required' => '⚠️ Email address is required!',
            'email.email' => '⚠️ Please enter a valid email address!',
            'email.unique' => '⚠️ This email is already registered!',
            'status.required' => '⚠️ Please select attendance status!',
            'status.in' => '⚠️ Invalid status selected!',
        ];

        // Validation rules
        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:students,email',
            'status' => 'required|in:present,absent'
        ], $messages);

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status
        ]);

        return redirect('/students')->with('success', '✅ Student added successfully!');
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student)
    {
        // Custom validation messages
        $messages = [
            'name.required' => '⚠️ Student name is required!',
            'name.string' => '⚠️ Name must be a valid text!',
            'name.max' => '⚠️ Name cannot exceed 255 characters!',
            'name.min' => '⚠️ Name must be at least 2 characters!',
            'email.required' => '⚠️ Email address is required!',
            'email.email' => '⚠️ Please enter a valid email address!',
            'email.unique' => '⚠️ This email is already registered!',
            'status.required' => '⚠️ Please select attendance status!',
            'status.in' => '⚠️ Invalid status selected!',
        ];

        // Validation rules
        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'status' => 'required|in:present,absent'
        ], $messages);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status
        ]);

        return redirect('/students')->with('success', '✅ Student updated successfully!');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect('/students')->with('success', '✅ Student deleted successfully!');
    }

    /**
     * Update student status (Present/Absent)
     */
    public function updateStatus(Request $request, Student $student)
    {
        $request->validate([
            'status' => 'required|in:present,absent'
        ]);

        $student->update([
            'status' => $request->status
        ]);

        return redirect('/students')->with('success', '✅ Status updated successfully!');
    }
}