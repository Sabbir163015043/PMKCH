<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Employee;
use App\Models\Admin\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $employees = Employee::latest()->get();
        return view('backend.pages.employee.employee-list', compact('website','employees'));
    }

    // get employee salary-----------------
    public function get_salary(Request $request)
    {
        $employee = Employee::find($request->cr_employee_id);
        if($employee){
            $salary = $employee->salary;
        }else{
            $salary = 0;
        }

        return response()->json(['salary' => $salary]);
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
            'name' => 'required|max:100',
            'phone' => 'required|max:100',
        ],[
            'name.required'=> 'Please give a name.',
            'phone.required'=> 'Please give a phone number.',
        ]);

        $employee = new Employee();

        $employee->name = Str::ucfirst($request->input('name'));
        $employee->phone = $request->input('phone');
        $employee->email = $request->input('email');
        $employee->address = $request->input('address');
        $employee->nid_no = $request->input('nid_no');
        $employee->joining_date = $request->input('joining_date');
        $employee->salary = $request->input('salary');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/employee/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $employee->image = $image_url;
        }

        $employee->save();
        return redirect()->back()->with('message','Employee added Successfully');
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
            'name' => 'required|max:100',
            'phone' => 'required|max:100',
        ],[
            'name.required'=> 'Please give a name.',
            'phone.required'=> 'Please give a phone number.',
        ]);

        $employee = Employee::find($id);

        $employee->name = Str::ucfirst($request->input('name'));
        $employee->phone = $request->input('phone');
        $employee->email = $request->input('email');
        $employee->address = $request->input('address');
        $employee->nid_no = $request->input('nid_no');
        $employee->joining_date = $request->input('joining_date');
        $employee->salary = $request->input('salary');

        $image = $request->file('image');

        if(isset($image)){
            if(file_exists($employee->image)){
                unlink($employee->image);
            }
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/employee/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $employee->image = $image_url;
        }

        $employee->save();
        return redirect()->back()->with('message','Employee updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
