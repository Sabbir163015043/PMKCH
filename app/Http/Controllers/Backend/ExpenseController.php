<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Expense;
use App\Models\Admin\ExpenseCategory;
use App\Models\Admin\Website;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $categorys = ExpenseCategory::latest()->get();
        $expenses = Expense::whereMonth('expense_date', Carbon::now()->month)->get();
        return view('backend.pages.expense.expense', compact('website','categorys','expenses'));
    }

    public function expense_report()
    {
        $website = Website::latest()->first();
        $categorys = ExpenseCategory::latest()->get();
        $expenses = Expense::latest()->get();
        return view('backend.pages.expense.expense-report', compact('website', 'expenses'));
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
            'cat_id' => 'required|max:100',
            'expense_amount' => 'required|max:100',
        ],[
            'cat_id.required'=> 'Please give a client.',
            'expense_amount.required'=> 'Please give a amount.',
        ]);

        $expense = new Expense();

        $expense->cat_id = $request->input('cat_id');
        $expense->expense_amount = $request->input('expense_amount');
        $expense->expense_date = $request->input('expense_date');
        $expense->remark = $request->input('remark');

        $expense->save();
        return redirect()->back()->with('message','Expense Added Successfully');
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
            'cat_id' => 'required|max:100',
            'expense_amount' => 'required|max:100',
        ],[
            'cat_id.required'=> 'Please give a client.',
            'expense_amount.required'=> 'Please give a amount.',
        ]);

        $expense = Expense::find($id);

        $expense->cat_id = $request->input('cat_id');
        $expense->expense_amount = $request->input('expense_amount');
        $expense->expense_date = $request->input('expense_date');
        $expense->remark = $request->input('remark');

        $expense->save();
        return redirect()->back()->with('message','Expense Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $expense = Expense::find($id);
        $expense->delete();

        return redirect()->back()->with('message','Expense deleted Successfully');
    }
}
