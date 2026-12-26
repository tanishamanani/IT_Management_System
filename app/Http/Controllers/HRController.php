<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Holiday;
use Carbon\Carbon;

class HRController extends Controller
{

    public function index()
    {
        // Get today's date
        $today = Carbon::today()->format('Y-m-d');

        // Fetch statistics for the HR dashboard
        $totalHolidays = Holiday::count();
        
        $upcomingHolidays = Holiday::where('holiday_date', '>=', $today)
            ->orderBy('holiday_date', 'asc')
            ->take(5) // Just show the next 5
            ->get();

        $pastHolidaysCount = Holiday::where('holiday_date', '<', $today)->count();

        // Pass data to the HR dashboard view
        return view('hr.dashboard', compact(
            'totalHolidays', 
            'upcomingHolidays', 
            'pastHolidaysCount'
        ));
    }
}
