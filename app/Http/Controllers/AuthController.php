<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

use App\Models\Student;


use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //register form 
    function showRegisterForm(){

        return view('register');
        
    }


    function store(Request $req){

      // Data Validation
        $validatedData = $req->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:5', 'confirmed:confirm_password'],
            'confirm_password' => ['required', 'min:5']
        ],[
            'name.required' => 'Name is Required',
            'name.min' => 'Name Should be 3 or greater than 3 Character',
            'email.required' => 'Email is Required',
            'email.email' => 'Enter Correct Email',
            'password.required' => 'password is Required',
            'password.confirmed' => 'Password and confirm password do not match.',
            'password.min' => 'password Should be 5 or greater than 5 Character',
            'confirm_password.required' => 'Confirm password is Required',
            'confirm_password.min' => 'Confirm password Should be 5 or greater than 5 Character'
        ]);


            // insert in table 
            $user = User::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => $validatedData['password']
            ]);
            
        return redirect('/login');

    }


    // SHOW LOGIN FORM
    function showLoginForm(){
        return view('login');
    }


    // USER LOGIN
    function login(Request $req){

        $validatedData = $req->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:5']
        ],[
            'email.required' => 'Email is Required',
            'email.email' => 'Enter Correct Email',
            'password.required' => "Password is Required",
            'password.min' => "Password Length Should Be 5 or Greater than 5"
        ]);

        // Check Credentials
        if(Auth::attempt($validatedData)){

            return redirect('/dashboard');

        }else{

            return redirect('/login')->withErrors([
                'login' => 'Email or Password is Incorrect'
            ]);

        }


    }


    // LOGOUT
    function logout(){

        Auth::logout();
    
        return redirect('/login');

    }

    // Get Dashboard
    function getDashboard(){

        $user = Auth::user();

        $totalStudents = Student::count();

        $totalCourses = Student::distinct()->count('course');

        $totalBatches = Student::distinct()->count('batch');

        $recentStudents = Student::latest()->take(5)->get();

        return view('dashboard', compact('user',
        'totalStudents',
        'totalCourses',
        'totalCourses',
        'totalBatches',
        'recentStudents',
        
        
        ));
    }

}
