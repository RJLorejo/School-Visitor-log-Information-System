<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Visit;

class DashboardController extends Controller
{


    public function index()
    {
        $totalToday = Visit::whereDate('created_at', today())->count();

        $inside = Visit::where('status', 'checked_in')->count();

        $total = Visit::count();

        $latest = Visit::with('visitor')
            ->latest()
            ->take(5)
            ->get();

        $visitsPerDay = Visit::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total')
        )
            ->whereDate('created_at', '>=', now()->subDays(15))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $visitsPerWeek = Visit::select(
            DB::raw('DATE(created_at - INTERVAL WEEKDAY(created_at) DAY) as week_start'),
            DB::raw('COUNT(*) as total')
        )
            ->where('created_at', '>=', now()->subWeeks(6))
            ->groupBy('week_start')
            ->orderBy('week_start', 'ASC')
            ->get();

        $visitsByDepartment = Visit::select(
            'department',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('department')
            ->orderBy('total', 'DESC')
            ->get();

        return view('dashboard.index', compact(
            'totalToday',
            'inside',
            'total',
            'latest',
            'visitsPerDay',
            'visitsPerWeek',
            'visitsByDepartment'
        ));
    }
    public function stats()
    {
        $todayVisitors = Visit::whereDate('date_of_visit', today())->count();
        $totalVisitors = Visit::count();
        $checkedIn = Visit::where('status', 'checked_in')->count();

        return response()->json([
            'today' => $todayVisitors,
            'total' => $totalVisitors,
            'active' => $checkedIn
        ]);
    }
}
