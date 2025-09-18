<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\Student; //import model Student
use App\Models\Teacher;
use App\Models\Activity;

//marshel suka ice cream 

class StudentController extends Controller
{
    public function index(){
        // $students = Student::all();//show all student
        $students= Student::paginate(2);//show 2 page perpage
        return view ('index',['students'=>$students]);
    }

    public function filter(){//select data berdasarkan attribute
       // $students = Student::where('score', '>=', 85)->get()//funct where menerima 3 parameter (atribute yang ingin di filter, operator, pembanding), jangan lupa pake get
        $students = Student::where('score', '>=', 85)->where('name', 'LIKE', '%x%')->get();//kalo mau pake dua kondisi ditambahin where lagi
        return view('filter', compact('students'));
    }

    public function show($id){
        $student = Student::find($id); 
        return view('show', ['student'=>$student]); 
    }

    public function create(){
        return view('create');
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'score'=>'required'
        ]);

        Student::create([
            'name' => $request->name,
            'score' => $request->score,
            'teacher_id' => 1
        ]);


        return Redirect::route('index');
    }

    public function edit(Student $student){
        return view('edit', compact('student'));
    }

    public function update(Request $request, Student $student){
        $student->update([
            'name' => $request->name,
            'score' => $request->score
        ]);
        return Redirect::route('index');
    }

    public function delete(Student $student){ //gabisa delete data yang dipake didatabase lain
        $student->delete();
        return Redirect::route('index');
    }

    // public function show($id){
    //     $student = Student::find($id); 
    //     $activities = $student->activities;
    //     return view('example', ['activities'=>$activities, 'student'=>$student]); 
    // }

    // public function show($id){
    //     $students = Activity::find($id)->students; //ambil data student dari activity
    //     return view('example', ['students'=>$students]); 
    // }

    // public function show($id){
    //     $name = Student::find($id)->teacher->name; //search data di Student by id lalu cari contactnya dan diambil addtess dari contactmya
    //     return view('example', ['name'=>$name]); 
    // }

    // public function show($id){
    //     $students = Teacher::find($id)->students; //langsung pass ke students nya aja (liat ke example blade)
    //     return view('example', ['students'=>$students]); 
    // }

    //  public function show($id){
    //     $address = Student::find($id)->contact->address; //search data di Student by id lalu cari contactnya dan diambil addtess dari contactmya
    //     return view('example', ['address'=>$address]); 
    // }

    // public function show($id){
    //     $name = Student::find($id)->name; //search data di Student by id lalu namanya diambil
    //     return view('example', ['name'=>$name]); //data nama yang tadi udah diambil dipassing ke halaman view(example.blade.php) untuk ditampilin
    // }
}
