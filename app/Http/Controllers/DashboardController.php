<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Log;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalLogs = Log::count();
        $todayLogs = Log::whereDate('created_at', today())->count();
        $todayIns = Log::whereDate('created_at', today())->where('type', 'IN')->count();
        $todayOuts = Log::whereDate('created_at', today())->where('type', 'OUT')->count();
        $newStudentsToday = Student::whereDate('created_at', today())->count();

        $recentLogs = Log::latest()->take(10)->get();

        // Students currently inside (last log was IN)
        $studentsInside = Log::with('student')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('logs')
                    ->groupBy('student_id');
            })
            ->where('type', 'IN')
            ->latest()
            ->take(8)
            ->get();

        $currentlyInside = $studentsInside->count();

        return view('dashboard.index', compact(
            'totalStudents',
            'totalLogs',
            'todayLogs',
            'todayIns',
            'todayOuts',
            'newStudentsToday',
            'recentLogs',
            'studentsInside',
            'currentlyInside'
        ));
    }
}
