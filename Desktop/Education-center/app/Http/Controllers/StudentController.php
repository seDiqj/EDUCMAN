<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentController extends \Illuminate\Routing\Controller
{
    public function index()
    {
        // ✅ فقط همین خط تغییر کرده
        $students = Student::with('classes')->latest()->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        $classes = ClassRoom::where('status','active')->get();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'gender' => 'nullable|in:male,female',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'class_rooms' => 'required|array'
        ]);

        DB::transaction(function() use ($request){

            $studentCode = 'STD-'.str_pad(Student::count()+1, 4, '0', STR_PAD_LEFT);

            $data = $request->only([
                'name','father_name','phone','email',
                'address','gender','dob','tazkira','status'
            ]);

            $data['student_code'] = $studentCode;
            $data['join_date'] = now();

            if($request->hasFile('photo')){
                $data['photo'] = $request->file('photo')->store('students','public');
            }

            $student = Student::create($data);

            $student->classes()->attach(
                collect($request->class_rooms)->mapWithKeys(function($id){
                    return [$id => [
                        'enroll_date' => now(),
                        'status' => 'active'
                    ]];
                })
            );
        });

        return redirect()->route('students.index')
            ->with('success','Student Registered Successfully');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::where('status','active')->get();
        return view('students.edit', compact('student','classes'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'gender' => 'nullable|in:male,female',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'class_rooms' => 'required|array'
        ]);

        $data = $request->only([
            'name','father_name','phone','email',
            'address','gender','dob','tazkira','status'
        ]);

        if($request->hasFile('photo')){
            if($student->photo){
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('students','public');
        }

        $student->update($data);

        $student->classes()->sync(
            collect($request->class_rooms)->mapWithKeys(function($id){
                return [$id => [
                    'enroll_date' => now(),
                    'status' => 'active'
                ]];
            })
        );

        return redirect()->route('students.index')
            ->with('success','Student Updated Successfully');
    }

    public function destroy(Student $student)
    {
        if($student->photo){
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return back()->with('success','Student Deleted');
    }
}
