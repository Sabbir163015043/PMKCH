<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Employee;
use App\Models\Admin\EmployeeSalaryPayment;
use App\Models\Admin\Website;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeSalaryController extends Controller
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
        $employeeSalary = EmployeeSalaryPayment::whereMonth('salary_date', Carbon::now()->month)->get();
        return view('backend.pages.employee.employee-salary', compact('website','employees','employeeSalary'));
    }
    public function salary_report()
    {
        $website = Website::latest()->first();
        $employeeSalary = EmployeeSalaryPayment::latest()->get();
        return view('backend.pages.employee.employee-salary-report', compact('website','employeeSalary'));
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
            'employee_id' => 'required|max:100',
            'salary_amount' => 'required|max:100',
        ],[
            'employee_id.required'=> 'Please give a client.',
            'salary_amount.required'=> 'Please give a amount.',
        ]);

        $employee_salary = new EmployeeSalaryPayment();

        $employee_salary->employee_id = $request->input('employee_id');
        $employee_salary->salary_amount = $request->input('salary_amount');
        $employee_salary->salary_date = $request->input('salary_date');
        $employee_salary->remark = $request->input('remark');

        $employee_salary->save();
        return redirect()->back()->with('message','Salary Successfully Paid');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $employee_salary = EmployeeSalaryPayment::find($id);
        $employee_salary->delete();
        return redirect()->back()->with('message','Salary Successfully Deleted');
    }
}
