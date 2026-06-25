<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Zone_Branch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class BranchZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $branches = Zone_Branch::orderBy('id', 'DESC')->get();
        return view('backend.pages.zone.index', compact('branches', 'website'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     public function store(Request $request)
    {
        $request->validate([
            'branch_name' => 'required',
        ],[
            'branch_name.required'=> 'Please give a unique Branch name.'
        ]);

        $branches = new Zone_Branch();

        $branches->parent_zone = $request->input('parent_zone');
        $branches->branch_name = Str::ucfirst($request->input('branch_name'));
        $branches->slug = Str::slug($request->input('branch_name'));
        $branches->branch_code = $request->input('branch_code');
        $branches->status = $request->input('status');

        $branches->save();

        return redirect()->back()->with('message','Branch/Zone added Successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'branch_name' => 'required',
    ]);

    $branch = Zone_Branch::findOrFail($id);

    $branch->parent_zone = $request->parent_zone;
    $branch->branch_name = Str::ucfirst($request->branch_name);
    $branch->slug = Str::slug($request->branch_name);
    $branch->branch_code = $request->branch_code;
    $branch->status = $request->status;

    $branch->save();

    return redirect()->back()->with('message', 'Updated Successfully');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $branch = Zone_Branch::findOrFail($id);

        $branch->delete();

        return redirect()->back()->with('message', 'Deleted Successfully');
    }
}
