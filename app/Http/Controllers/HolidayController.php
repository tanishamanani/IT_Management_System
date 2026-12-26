<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Holiday;

class HolidayController extends Controller
{
    // For Employees: Just the Calendar
    public function viewCalendar() {
        $holidays = Holiday::all();
        return view('user.holiday_cal', compact('holidays'));
    }


    public function adminIndex() {
    $days = Holiday::orderBy('holiday_date', 'desc')->get();
    return view('admin.holiday', compact('days'));
}

    public function editHoliday(string $id)
{
    // Get the specific holiday to edit
    $holiday = Holiday::findOrFail($id);
    // Get all holidays so the table still shows below the form
    $days = Holiday::orderBy('holiday_date', 'desc')->get();
    
    return view('admin.holiday', compact('holiday', 'days'));
}

 public function updateHoliday(Request $request, string $id)
{
    $request->validate([
        'title' => 'required',
        'holiday_date' => 'required|date',
        'type' => 'required|in:public,company',
        'description' => 'nullable|string',
    ]);

    $holiday = Holiday::findOrFail($id);
    $holiday->update([
        'title'        => $request->title,
        'holiday_date' => $request->holiday_date,
        'type'         => $request->type,
        'description'  => $request->description,
        'updateed_at'  => now(),   
    ]);

    return redirect()->route('holidays.admin')->with('success', 'Holiday updated!');
}

    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'holiday_date' => 'required|date',
            'type' => 'required|in:public,company',
            'description' => 'nullable|string',
        ]);

        Holiday::create([
            'title'          => $request->title,
            'holiday_date'   =>$request->holiday_date,
            'type'           =>$request->type,
            'description'    =>$request->description,
            'created_at'     => now(),   
            ]);

        return back()->with('success', 'Holiday added!');
    }


  public function destroyHoliday(string $id)
{
    $holiday = Holiday::find($id);

    if (!$holiday) {
        return response()->json([
            'message' => 'Holiday not found!',
            'status' => 0
        ], 404);
    }

    try {
        $holiday->delete();
        return response()->json([
            'message' => 'Holiday deleted successfully!',
            'status' => 1
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Server Error: ' . $e->getMessage(),
            'status' => 0
        ], 500);
    }
}

}
