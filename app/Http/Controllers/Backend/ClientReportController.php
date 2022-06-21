<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Client;
use App\Models\Admin\ClientDeposit;
use App\Models\Admin\ClientExpense;
use App\Models\Admin\Website;
use Illuminate\Http\Request;

class ClientReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $clients = Client::latest()->get();
        return view('backend.pages.client.client-report', compact('website','clients'));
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $balance = 0;
        $website = Website::latest()->first();
        $r_client = Client::find($id);
        $clientDeposits = ClientDeposit::where('client_id', $id)->orderBy('id', 'ASC')->get();
        $clientExpenses = ClientExpense::where('client_id', $id)->orderBy('id', 'ASC')->get();
        if(!$clientDeposits && !$clientExpenses){
            return redirect()->back()->with('error','This client has no transaction!');
        }

        if(!$clientDeposits){
            $totalDeposit = 0;
        }

        if(!$clientExpenses){
            $totalExpense = 0;
        }

        $totalDeposit = $clientDeposits->sum('deposit_amount');
        $totalExpense = $clientExpenses->sum('expense_amount');
        $balance = $totalDeposit - $totalExpense;

        return view('backend.pages.client.client-report-details', compact('website','r_client','clientDeposits','clientExpenses','totalDeposit','totalExpense','balance'));
    }

    public function client_expense_report($id, $client_id)
    {
        $balance = 0;
        $website = Website::latest()->first();
        $r_client = Client::find($client_id);
        $clientDeposits = ClientDeposit::where('client_id', $client_id)->where('id', $id)->first();
        $clientExpenses = ClientExpense::where('client_id', $client_id)->where('deposit_id', $id)->orderBy('id', 'ASC')->get();
        if(!$clientDeposits && !$clientExpenses){
            return redirect()->back()->with('error','This client has no transaction!');
        }

        if(!$clientDeposits){
            $totalDeposit = 0;
        }

        if(!$clientExpenses){
            $totalExpense = 0;
        }

        $totalDeposit = $clientDeposits->deposit_amount;
        $totalExpense = $clientExpenses->sum('expense_amount');
        $balance = $totalDeposit - $totalExpense;

        return view('backend.pages.client.client-deposit-report-details', compact('website','r_client','clientDeposits','clientExpenses','totalDeposit','totalExpense','balance'));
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
        //
    }
}
