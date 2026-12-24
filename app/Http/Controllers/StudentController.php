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

        return redirect('/students/list');

    }


    // Retrive Student List
    function studentList(Request $req){

        // Search functionality
        $search = $req->input('search');

        if($search){

            $students = Student::where('name', 'LIKE', "%$search%")
            ->orWhere('email', 'LIKE', "%$search%")
            ->orWhere('phone', 'LIKE', "%$search%")
            ->orWhere('course', 'LIKE', "%$search%")
            ->orWhere('batch', 'LIKE', "%$search%")
            ->paginate(10);

        }else{
            $students = Student::paginate(10);
        }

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

        // Studnet object
        $student = Student::find($studentId);

        $student->update($validatedData);

        return redirect('/students/list');

    }


    // Delete function
    function delete($studentId){

        $student = Student::find($studentId);

        $student->delete();

        return redirect('students/list');

    }


}
