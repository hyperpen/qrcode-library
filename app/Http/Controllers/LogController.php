<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $logs = Log::query()
            ->whereDate('created_at', $date)
            ->when($request->search, fn($q) => $q->where('student_name', 'like', "%{$request->search}%")
                ->orWhere('student_id', 'like', "%{$request->search}%")
                ->orWhere('course', 'like', "%{$request->search}%"))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->course, fn($q) => $q->where('course', $request->course))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $totalLogs = Log::whereDate('created_at', $date)->count();
        $insLogs = Log::whereDate('created_at', $date)->where('type', 'IN')->count();
        $outsLogs = Log::whereDate('created_at', $date)->where('type', 'OUT')->count();
        $courses = Log::distinct()->pluck('course')->filter()->sort()->values();

        return view('logs.index', compact('logs', 'totalLogs', 'insLogs', 'outsLogs', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string',
            'type'       => 'required|in:IN,OUT',
        ]);

        $student = Student::where('student_id', $request->student_id)->first();

        if (!$student) {
            return redirect()->back()->with('error', 'Student ID not found in the system.');
        }

        Log::create([
            'student_id'   => $student->student_id,
            'student_name' => $student->name,
            'course'       => $student->course,
            'year'         => $student->year,
            'type'         => $request->type,
            'device_id'    => 'manual',
        ]);

        return redirect()->route('logs.index')
            ->with('success', "Log entry for {$student->name} ({$request->type}) saved.");
    }

    public function destroy(Log $log)
    {
        $log->delete();
        return redirect()->route('logs.index')->with('success', 'Log entry deleted.');
    }

    public function export(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();
        $logs = Log::whereDate('created_at', $date)->latest()->get();

        $filename = 'library-logs-' . $date->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['#', 'Student ID', 'Name', 'Course', 'Year', 'Type', 'Date', 'Time']);
            foreach ($logs as $i => $log) {
                fputcsv($file, [
                    $i + 1,
                    $log->student_id,
                    $log->student_name,
                    $log->course,
                    $log->year,
                    $log->type,
                    Carbon::parse($log->created_at)->format('Y-m-d'),
                    Carbon::parse($log->created_at)->format('h:i:s A'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
