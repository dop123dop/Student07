<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('major')->latest()->get();

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $majors = Major::all();

        return view('students.create', compact('majors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_code' => 'required|string|max:50|unique:students,student_code',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:students,email',
            'major_id' => 'nullable|exists:majors,id',
        ]);

        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'เพิ่มข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load('major');

        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $majors = Major::all();

        return view('students.edit', compact('student', 'majors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'student_code' => 'required|string|max:50|unique:students,student_code,' . $student->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:students,email,' . $student->id,
            'major_id' => 'nullable|exists:majors,id',
        ]);

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'แก้ไขข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'ลบข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }
}
