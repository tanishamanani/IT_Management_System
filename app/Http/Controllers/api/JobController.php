<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobOpening;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\CarrierApplication;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $jobs = JobOpening::with(['creator', 'updater'])->get();
        return view('admin.job-data', compact('jobs'));
    }

    public function indexCareer()
    {
      $careers = CarrierApplication::all(); 
      return view('admin.career_table', compact('careers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get unique categories currently in the table to show in the dropdown
    $existingCategories = JobOpening::whereNotNull('category')
                                    ->distinct()
                                    ->pluck('category');

    return view('admin.job-openings', compact('existingCategories'));
        
    
    //return view('admin.job-openings');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'positions' => 'required|integer|min:1',
            'category'    => 'nullable|string|max:100',
        ]);

        JobOpening::create([
            'title'       => $request->title,
            'description' => $request->description,
            'positions'   => $request->positions,
            'category'    => $request->category,
            'entery_date' => now(),
            'entry_by'    => auth()->id() ?? 1, 
        ]);

        return redirect()->route('job')->with('success', 'Job opening added successfully.');
    }


    public function jobTablePage()
{
    $jobs = JobOpening::all(); 
    return view('job_table', compact('jobs'));

}

public function CareerTablePage()
{
    $careers = CarrierApplication::with('job', 'creator', 'updater')
        ->orderBy('id', 'desc')
        ->get(); // fetch all applications
    return view('admin.career_table', compact('careers'));
}


public function downloadResume($id)
{
    $application = CarrierApplication::findOrFail($id);

    // Check if the file exists before trying to download
    if (Storage::disk('public')->exists($application->resume)) {
        return Storage::disk('public')->download($application->resume, "Resume_{$application->name}.pdf");
    }

    return redirect()->back()->with('error', 'File not found on server.');
}

/**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      
    $job = JobOpening::findOrFail($id);
    return view('admin.job-openings', compact('job'));
    }

     public function editCareer(string $id)
    {
    $career = CarrierApplication::findOrFail($id);
    $jobs   = JobOpening::all();   // 👈 ADD THIS LINE

    return view('admin.career_edit', compact('career', 'jobs'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'positions'     => 'required|integer|min:1',
            'job_type'      => 'required|in:Full Time,Part Time',
            'category'      => 'nullable|string|max:255',
        ]);

        
        $job = JobOpening::findOrFail($id);

        
        $job->update([
            'title'       => $request->title,
            'description' => $request->description,
            'positions'   => $request->positions,
            'job_type'    => $request->job_type,
            'category'    => $request->category,
            'update_date' => now(),
            'update_by'   => auth()->id() ?? 1, 
        ]);

       
        return redirect()->route('job')->with('success', 'Job updated successfully!');
    }

    public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,interview,onboarding,reject,selected'
    ]);

    CarrierApplication::findOrFail($id)->update([
        'status' => $request->status,
        'update_date' => now(),
        'update_by' => auth()->id() ?? 1
    ]);

    return back();
}


      public function updateCareer(Request $request, string $id)
    {
        
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'content'     => 'required|string|max:255',
            'description' => 'nullable|string',
            'job_id'      => 'required|exists:job_opening,id',
        ]);

        
        $career = CarrierApplication::findOrFail($id);

        
        $career->update([
            'name'        => $request->name,
            'email'       => $request->email,
            'content'     => $request->content,
            'description' => $request->description,
            'job_id'      => $request->job_id,
            'update_date' => now(),
            'update_by'   => auth()->id() ?? 1
        ]);

       
        return redirect()->route('career.table')->with('success', 'Career Application updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */


public function destroy(string $id)
{
    $job = JobOpening::find($id);

    if (is_null($job)) {
        return response()->json([
            'message' => 'Job does not exist!',
            'status' => 0
        ], 404);
    }

    try {
        // This will now just set the deleted_at column
        $job->delete();

        return response()->json([
            'message' => 'Job archived successfully (Soft Deleted)',
            'status' => 1
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error: ' . $e->getMessage(),
            'status' => 0
        ], 500);
    }
}


// 1. Show the Trash View
public function trashed()
{
    $jobs = JobOpening::onlyTrashed()->get();
    return view('admin.trashed', compact('jobs'));
}

// 2. Restore a Job
public function restore($id)
{
    $job = JobOpening::withTrashed()->findOrFail($id);
    $job->restore();
    return response()->json(['status' => 1, 'message' => 'Job restored!']);
}

// 3. Permanent Delete (Optional)
public function forceDelete($id)
{
    $job = JobOpening::withTrashed()->findOrFail($id);

    try {
        DB::beginTransaction();
        
        // 1. Manually wipe the applications first to avoid SQL errors
        DB::table('carrier_applications')->where('job_id', $id)->delete();

        // 2. Permanently remove the job from the database
        $job->forceDelete(); 
        
        DB::commit();

        return response()->json(['status' => 1, 'message' => 'Permanently removed!']);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
        'status' => 0,
        'error' => $e->getMessage(),
        'line' => $e->getLine()
    ], 500);
    }
}



public function destroyCareer(string $id)
{
    $career = CarrierApplication::find($id);

    if (is_null($career)) {
        return response()->json([
            'message' => 'Application does not exist!',
            'status' => 0
        ], 404);
    }

    DB::beginTransaction();
    try {
        $career->delete();
        DB::commit();

        return response()->json([
            'message' => 'Application deleted successfully',
            'status' => 1
        ], 200);
    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'message' => 'Internal server error',
            'status' => 0
        ], 500);
    }
}

}
