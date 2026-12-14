<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

// Rule Validation class
use Illuminate\Validation\Rule;

class StudentController extends Controller
{

    // Get add Student Form
    public function addStudentForm(){
        return view('add-student');
    }


    // Store Student Information
    public function store(Request $req){

$validatedData =  $req->validate([
                    'name' => ['required', 'min:3', 'max:50'],
                    'email' => ['required', 'email', 'unique:students,email'],
                    'phone' => ['required', 'digits:11'],
                    'course' => ['required'],
                    'batch' => ['required']
                 ]);


        Student::create($validatedData);

        return redirect('/students');

    }


    // Retrive Student List
    function studentList(){

        $students = Student::all();

        return view('students', compact('students'));

    
    }


    // Edit Student
    function edit($studentId){
        
        $student = Student::find($studentId);

        return view('edit-student', compact('student'));

    }


    function update(Request $req, $studentId){

        $validatedData = $req->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', Rule::unique('students', 'email')->ignore($studentId)],
            'phone' => ['required', 'digits:11'],
            'course' => ['required', 'min:3'],
            'batch' => ['required', 'min:3'],
        ]);

        // Studnet objectd
        $student = Student::find($studentId);

        $student->update($validatedData);

        return redirect('/students/list');


    }


}
