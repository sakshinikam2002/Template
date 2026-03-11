<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class TempController extends Controller
{

public function index()
{
return view('temp.index');
}

public function about()
{
return view('temp.about');
}

public function contact()
{
return view('temp.contact');
}

public function students()
{
$students = Student::all();
return view('temp.students', compact('students'));
}

public function addStudent()
{
return view('temp.add_student');
}

public function storeStudent(Request $request)
{

Student::create([
'name'=>$request->name,
'email'=>$request->email
]);

return redirect('/students');

}

}