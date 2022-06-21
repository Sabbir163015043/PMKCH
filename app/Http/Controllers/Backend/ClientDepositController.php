<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Client;
use App\Models\Admin\ClientDeposit;
use App\Models\Admin\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientDepositController extends Controller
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
        $clientDeposits = ClientDeposit::latest()->get();
        return view('backend.pages.client.client-deposit', compact('website','clients','clientDeposits'));
    }

    public function get_client_deposit(Request $request)
    {
        $client_id = $request->client_id;

        if (!$client_id) {
            $html = '<option value="">'.'Select Deposit'.'</option>';
        } else {
            $html = '<option value="">'.'Select Deposit'.'</option>';
            $deposit = ClientDeposit::where('client_id', $client_id)->get();
            foreach ($deposit as $deposit) {
                $html .= '<option value="'.$deposit->id.'">'.$deposit->deposit_no.'('.$deposit->deposit_amount.'Tk)</option>';
            }
        }

        return response()->json(['html' => $html]);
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
            'client_id' => 'required|max:100',
            'deposit_amount' => 'required|max:100',
        ],[
            'client_id.required'=> 'Please give a client.',
            'deposit_amount.required'=> 'Please give a amount.',
        ]);

        $eV_no = ClientDeposit::where('client_id', $request->input('client_id'))->select('deposit_no')->latest()->first();
        if (empty($eV_no->deposit_no)) {
            $deposit_no = 'DEP-101';
        } else {
            $last_deposit_no = substr($eV_no->deposit_no, -3);
            $last_deposit_no = $last_deposit_no + 1;
            $deposit_no = 'DEP-'.$last_deposit_no;
        }

        $client_deposit = new ClientDeposit();

        $client_deposit->client_id = $request->input('client_id');
        $client_deposit->deposit_no = $deposit_no;
        $client_deposit->deposit_amount = $request->input('deposit_amount');
        $client_deposit->deposit_date = $request->input('deposit_date');
        $client_deposit->remark = $request->input('remark');

        $client_deposit->save();
        return redirect()->back()->with('message','Deposit added Successfully');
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
            'client_id' => 'required|max:100',
            'deposit_amount' => 'required|max:100',
        ],[
            'client_id.required'=> 'Please give a client.',
            'deposit_amount.required'=> 'Please give a amount.',
        ]);

        $client_deposit = ClientDeposit::find($id);

        $client_deposit->client_id = $request->input('client_id');
        $client_deposit->deposit_amount = $request->input('deposit_amount');
        $client_deposit->deposit_date = $request->input('deposit_date');
        $client_deposit->remark = $request->input('remark');

        $client_deposit->save();
        return redirect()->back()->with('message','Deposit updated Successfully');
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
