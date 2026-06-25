<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Employed;
use App\Models\Backend\Employe_histories;
use App\Models\Backend\Designation;
use App\Models\Backend\Zone_Branch;
use Carbon\Carbon;


class EmployeHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

       $employees = Employed::where('status', 1)->latest()->get();
       $designations = Designation::latest()->get();
       $zones = Zone_Branch::whereNull('parent_zone')->latest()->get();
       $branches = Zone_Branch::latest()->get();

        $histories = Employe_histories::with(['employee','designation','branch','zone'])->latest()->get();

        return view('backend.pages.employee-history.index', compact('histories','employees','designations','zones','branches'));
    }


    public function getBranchByZone(Request $request)
    {
        $branches = Zone_Branch::where('parent_zone', $request->zone_id)->get();

        return response()->json($branches);
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id'    => 'required',
            'designation_id' => 'required',
            'zone_id'        => 'required',
            'start_date'     => 'required|date',
            'remarks'        => 'nullable',
        ]);

        /*
        |----------------------------------------------
        | 1. OLD CURRENT HISTORY CLOSE
        |----------------------------------------------
        */

        Employe_histories::where('employee_id', $request->employee_id)
            ->where('is_current', 1)
            ->update([
                'is_current' => 0,
                'end_date'   => Carbon::now(),
            ]);

        /*
        |----------------------------------------------
        | 2. NEW HISTORY CREATE
        |----------------------------------------------
        */

        Employe_histories::create([
            'employee_id'    => $request->employee_id,
            'designation_id' => $request->designation_id,
            'zone_id'        => $request->zone_id,
            'branch_id'      => $request->branch_id,
            'start_date'     => $request->start_date,
            'end_date'     => $request->end_date,
            'remarks'        => $request->remarks,
            'is_current'     => 1,
        ]);

        return back()->with('success', 'Employee history added successfully!');
    }

public function update(Request $request, $id)
{
    $request->validate([
        'employee_id'    => 'required',
        'designation_id' => 'required',
        'zone_id'        => 'required',
        'start_date'     => 'required|date',
        'end_date'       => 'nullable|date',
        'remarks'        => 'nullable',
    ]);

    $history = Employe_histories::findOrFail($id);

    /*
    |-----------------------------------------
    | CHECK CURRENT STATUS LOGIC
    |-----------------------------------------
    */

    if (!$request->end_date) {

        // অন্য current থাকলে সেটাকে close করা
        Employe_histories::where('employee_id', $request->employee_id)
            ->where('id', '!=', $id)
            ->where('is_current', 1)
            ->update([
                'is_current' => 0,
                'end_date'   => now(),
            ]);

        $isCurrent = 1;

    } else {
        $isCurrent = 0;
    }

    /*
    |-----------------------------------------
    | UPDATE HISTORY
    |-----------------------------------------
    */

    $history->update([
        'employee_id'    => $request->employee_id,
        'designation_id' => $request->designation_id,
        'zone_id'        => $request->zone_id,
        'branch_id'      => $request->branch_id,
        'start_date'     => $request->start_date,
        'end_date'       => $request->end_date,
        'remarks'        => $request->remarks,
        'is_current'     => $isCurrent,
    ]);

    return back()->with('success', 'Employee history updated successfully!');
}
    public function destroy($id)
    {
        $history = Employe_histories::find($id);
        $history->delete();

        return redirect()->back()->with('error','Employee history deleted Successfully!');
    }
}
