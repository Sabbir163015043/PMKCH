<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Designation;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $designations = Designation::orderBy('id', 'DESC')->get();
        return view('backend.pages.designation.index', compact('designations', 'website'));
    }

  public function store(Request $request)
    {

        $request->validate([

            'name' => 'required|unique:designations,name',
            'grade' => 'required',
            'status' => 'required|in:0,1',

        ], [

            'name.required' => 'Designation name is required.',
            'name.unique' => 'This designation already exists.',

            'grade.required' => 'Grade field is required.',

            'status.required' => 'Please select status.',

        ]);


        $designation = new Designation();

        $designation->name = $request->name;
        $designation->grade = $request->grade;
        $designation->status = $request->status;

        $designation->save();

        return redirect()
                ->back()
                ->with('message', 'Designation added successfully.');
    }
public function update(Request $request, $id)
    {

        $designation = Designation::findOrFail($id);

        $request->validate([

            'name' => 'required|unique:designations,name,' . $designation->id,
            'grade' => 'required',
            'status' => 'required|in:0,1',

        ], [

            'name.required' => 'Designation name is required.',
            'name.unique' => 'This designation already exists.',

            'grade.required' => 'Grade field is required.',

            'status.required' => 'Please select status.',

        ]);


        $designation->name = $request->name;
        $designation->grade = $request->grade;
        $designation->status = $request->status;

        $designation->save();

        return redirect()->back()->with('warning', 'Designation updated successfully.');
    }

    public function destroy($id)
    {

        $designation = Designation::findOrFail($id);

        $designation->delete();

        return redirect()->back()->with('error', 'Designation deleted successfully.');
    }


}
