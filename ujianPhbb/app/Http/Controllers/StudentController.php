<?php

namespace App\Http\Controllers;

use App\Models\{Student, Major, Classroom};
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with(['major','classroom'])
            ->where('nama','like','%'.$request->search.'%')
            ->orWhere('nis','like','%'.$request->search.'%')
            ->paginate(5);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create', [
            'majors' => Major::all(),
            'classrooms' => Classroom::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students',
            'nama' => 'required|min:3',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'major_id' => 'required',
            'classroom_id' => 'required',
            'status' => 'required'
        ]);

        Student::create($request->all());
        return redirect()->route('students.index');
    }

    public function edit(Student $student)
    {
        return view('students.edit', [
            'student' => $student,
            'majors' => Major::all(),
            'classrooms' => Classroom::all()
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis,'.$student->id,
            'nama' => 'required|min:3',
            'tanggal_lahir' => 'before_or_equal:today'
        ]);

        $student->update($request->all());
        return redirect()->route('students.index');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return back();
    }
}
