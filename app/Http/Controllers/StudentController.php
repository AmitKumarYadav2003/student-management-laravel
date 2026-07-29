<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Read - sab students dikhana
    public function index() {
        $students = Student::all();
        return view('students-list', ['students' => $students]);
    }

    // Create form dikhana
    public function create() {
        return view('create-student');
    }

    // Create - naya student save karna
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|max:255',
            'course' => 'required|max:255'
     ]);
        Student::create([
            'name' => $request->name,
            'course' => $request->course
        ]);
        return redirect('/students');
    }

    // Edit form dikhana
    public function edit($id) {
        $student = Student::find($id);
        return view('edit-student', ['student' => $student]);
    }

    // Update - existing student ka data save karna
    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|max:255',
            'course' => 'required|max:255'
        ]);
        
        $student = Student::find($id);
        $student->update([
            'name' => $request->name,
            'course' => $request->course
        ]);
        return redirect('/students');
    }

    // Delete - student hatana
    public function destroy($id) {
        Student::destroy($id);
        return redirect('/students');
    }
}