<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Http\Request;

class ClassRoomController extends \Illuminate\Routing\Controller
{
    /**
     * Display a listing of the classes.
     */
    public function index()
    {
        $classes = ClassRoom::with('students')
                    ->latest()
                    ->paginate(10); // ✅ فقط اینجا تغییر کرد

        return view('classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new class.
     */
    public function create()
    {
        $students = Student::all();
        return view('classes.create', compact('students'));
    }

    /**
     * Store a newly created class in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'teacher' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
            'students' => 'nullable|array',
        ]);

        $class = ClassRoom::create(
            $request->only('name','teacher','description','capacity','status')
        );

        if ($request->students) {
            $class->students()->attach($request->students);
        }

        return redirect()->route('classes.index')
            ->with('success', 'Class created successfully');
    }

    /**
     * Display the specified class.
     */
    public function show(ClassRoom $class)
    {
        $class->load('students');
        return view('classes.show', compact('class'));
    }

    /**
     * Show the form for editing the specified class.
     */
    public function edit(ClassRoom $class)
    {
        $students = Student::all();
        $class->load('students');
        return view('classes.edit', compact('class', 'students'));
    }

    /**
     * Update the specified class in storage.
     */
    public function update(Request $request, ClassRoom $class)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'teacher' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
            'students' => 'nullable|array',
        ]);

        $class->update(
            $request->only('name','teacher','description','capacity','status')
        );

        $class->students()->sync($request->students ?? []);

        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully');
    }

    /**
     * Remove the specified class from storage.
     */
    public function destroy(ClassRoom $class)
    {
        $class->students()->detach();
        $class->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully');
    }
}
