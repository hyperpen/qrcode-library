<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Log;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->sort ?? 'recent'; // 'recent' | 'az' | 'za'

        $students = Student::query()
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('student_id', 'like', "%{$request->search}%"))
            ->when($request->course, fn($q) => $q->where('course', $request->course))
            ->when($request->year,   fn($q) => $q->where('year',   $request->year))
            ->when($sort === 'az',     fn($q) => $q->orderBy('name', 'asc'))
            ->when($sort === 'za',     fn($q) => $q->orderBy('name', 'desc'))
            ->when($sort === 'recent', fn($q) => $q->latest())
            ->get();


        $courses = Student::distinct()->pluck('course')->filter()->sort()->values();

        return view('students.index', compact('students', 'courses', 'sort'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|unique:students,student_id|max:50',
            'name'       => 'required|string|max:255',
            'course'     => 'required|string|max:100',
            'year'       => 'required|string|max:50',
        ]);

        $student = Student::create($validated);

        return redirect()->route('students.create')
            ->with('success', "Student {$student->name} registered successfully!")
            ->with('new_student', [
                'id'         => $student->id,
                'student_id' => $student->student_id,
                'name'       => $student->name,
                'course'     => $student->course,
                'year'       => $student->year,
            ]);
    }

    public function show(Student $student)
    {
        $logs = $student->logs()->latest()->paginate(20);
        return view('students.show', compact('student', 'logs'));
    }

    public function edit(Student $student)
    {
        $recentLogs = Log::where('student_id', $student->student_id)
            ->latest()->take(5)->get();

        return view('students.edit', compact('student', 'recentLogs'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'course' => 'required|string|max:100',
            'year'   => 'required|string|max:50',
        ]);

        $student->update($validated);

        // Sync the name/course/year snapshot in existing logs
        Log::where('student_id', $student->student_id)->update([
            'student_name' => $validated['name'],
            'course'       => $validated['course'],
            'year'         => $validated['year'],
        ]);

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} updated successfully!");
    }

    public function print(Student $student)
    {
        return view('students.print', compact('student'));
    }

    public function destroy(Student $student)
    {
        $name = $student->name;
        Log::where('student_id', $student->student_id)->delete();
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', "{$name} has been removed.");
    }
}
