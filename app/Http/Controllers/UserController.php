<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Report;


class UserController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    public function registerpage()
    {
        return view('form.register');
    }

    public function register_logic(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:_users,email',
            'phone' => 'required|string|min:5|max:15',
            'password' => 'required|string|min:4|confirmed',
            'role' => 'required|in:Student,Teacher',
            'terms' => 'required|accepted', 
        ], [
         
            'email.unique' => 'This email is already registered.',
            'password.confirmed' => 'Password confirmation does not match.',
            'terms.accepted' => 'You must agree to the Terms & Conditions.',
            'role.required' => 'Please select a role.',
        ]);

        $role=$request->role;

        if ($role=='Teacher'){
            $role='Pendding';
        }


        

        // Create the user with hashed password
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' =>Hash::make($request->password), // Hash the password
            'role' => $role,
        ]);
        if ($role=='Pendding'){
        return redirect()->route('login')->with('teacher','waiting for approval by admin ');
        }
        return redirect()->route('login')->with('success', 'User registered successfully');


    }

    public function login()
    {
        return view('form/login');
    }
    public function login_logic(Request $request){
        $result = $request->only('password','email');

        if (Auth::attempt($result)){
            $Student=Auth::user();

            if ($Student->role=='Admin'){
                return redirect()->route('dashboard');
            }
            
            elseif($Student->role=='Pendding'){
                return redirect()->back()->with('teacher','waiting for approval by admin ');
            }  

            elseif($Student->role=='Teacher'){
             return redirect()->route('teacher')->with('success', 'User registered successfully');
            }       
            else{
              return redirect()->route('student')->with('success', 'User registered successfully');
            }

        }else{
            return redirect()->route('login')->with('error','can not find you email and password');

        }


    }


    public function student(){
        return view('userpage');
    }
    public function teacher(){
        return view('Teacherpage');
    }
    public function cform (){
        return view('form.coursForm');
    }
    public function rform(){
        return view ('form.reportForm');
        
    }
    public function studentform(){
        return view ('form.student');
    }
    public function teacherform(){
        return view('form.teacherForm');
    }
    public function studentform_logic(Request $request){
        $request->validate([
            'name'=>'required|string|max:255',
            'gender'=>'required|string|max:255',
            'age'=>'required|string|max:3',
            'phone'=>'required|string|min:5'
        ],
    [
        'name.required'=>'Please Enter your name ',
        'gender.required'=>'Enter your gender please ',
        'age.max'=>'Age can not greater then 100',
        'phone.max'=>'phone number  required ',
         
    ]);

    Student::create([
        'name'=>$request->name,
        'gender'=>$request->gender,
        'age'=>$request->age,
        'phone'=>$request->phone,

    ]);
    return redirect()->back()->with('success','Add student success fully ');
        
    }


    public function teacherform_logic(Request $request){
         $request->validate([
            'name'=>'required|string|max:255',
            'gender'=>'required|string|max:255',
            'age'=>'required|string|max:3',
            'phone'=>'required|string|min:5'
        ],
    [
        'name.required'=>'Please Enter your name ',
        'gender.required'=>'Enter your gender please ',
        'age.max'=>'Age can not greater then 100',
        'phone.max'=>'phone number  required ',
         
    ]);
    Teacher::create([
        'name'=>$request->name,
        'gender'=>$request->gender,
        'age'=>$request->age,
        'phone'=>$request->phone,

    ]);

    return redirect()->back()->with('success','Add teacher successfully');
         

    }




   public function courseform_logic(Request $request){
     
       $request->validate([
            'name'=>'required|string|max:255',
            'gender'=>'required|string|max:255',
            'age'=>'required|string|max:3',
            'phone'=>'required|string|min:5'
        ],
    [
        'name.required'=>'Please Enter your name ',
        'gender.required'=>'Enter your gender please ',
        'age.max'=>'Age can not greater then 100',
        'phone.max'=>'phone number  required ',
         
    ]);
    Course::create([
        'name'=>$request->name,
        'gender'=>$request->gender,
        'age'=>$request->age,
        'phone'=>$request->phone,

    ]);


    return redirect()->back()->with('success','Add course successfully');
    
   }

   public function reportform_logic(Request $request){
    $request->validate([
        'name'=>'required|string|max:20',
        'gender'=>'required|string',
        'age'=>'required|string|max:300',
        'phone'=>'required|string',

    ],[
        'name.required'=>'maximun only 20 character',
        'gender.required'=>'Please Enter typpe',
        'age.required'=>'total page limite only 300 page',
        'phone.rewuired'=>'Please Enter reportID ',
    ]);
    Report::create([
        'title'=>$request->name,
        'type'=>$request->gender,
        'totalpage'=>$request->age,
        'reportId'=>$request->phone,

    ]);
    return redirect()->back()->with('success','Add report success fully');
   }

   //  table page
   public function  studentlist(){
    $students= Student::all();
    return view('list.studentList',compact('students'));
   }

   

}

