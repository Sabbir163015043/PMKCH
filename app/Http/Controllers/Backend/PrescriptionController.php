<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Prescription;
use App\Models\Backend\PatientProfile;
use App\Models\Backend\Product;
use App\Models\Backend\Zone_Branch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $presciptions = Prescription::with(['patient','product'])
                        ->where('user_id', Auth::id())
                        ->latest()
                        ->get();
        $members = PatientProfile::where('status', '1')->orderBy('id','DESC')->get();
        $products = Product::where('status', '1')->orderBy('id','DESC')->get();
        return view('backend.pages.presciption.index', compact('presciptions', 'website','members','products'));
    }

    public function store(Request $request)
    {
       $request->validate([
            'member_id' => 'required',
        ]);

        $presciptions = new Prescription();

        $presciptions->blood_group = $request->input('blood_group');
        $presciptions->mfi = $request->input('mfi');
        $presciptions->community = $request->input('community');
        $presciptions->height = $request->input('height');
        $presciptions->weight = $request->input('weight');
        $presciptions->test = $request->input('test');

        $presciptions->cc = $request->input('cc');
        $presciptions->bp = $request->input('bp');
        $presciptions->pulse = $request->input('pulse');
        $presciptions->fm = $request->input('fm');
        $presciptions->advice = $request->input('advice');
        $presciptions->next_weak = $request->input('next_weak');
        $presciptions->type = $request->input('type');

        $presciptions->dm = $request->input('dm');
        $presciptions->htn = $request->input('htn');
        $presciptions->kd = $request->input('kd');
        $presciptions->cvd = $request->input('cvd');
        $presciptions->nc = $request->input('nc');
        $presciptions->imd = $request->input('imd');

        $product_id =trim(implode("|",$request->product_id),"|");
        $presciptions->product_id = $product_id;

        $time =trim(implode("|",$request->time),"|");
        $presciptions->time = $time;

        $days =trim(implode("|",$request->days),"|");
        $presciptions->days = $days;

        $comments =trim(implode("|",$request->comments),"|");
        $presciptions->comments = $comments;

        $presciptions->member_id = $request->input('member_id');
        $presciptions->user_id = $request->input('user_id');


        $presciptions->save();

        return redirect()->back()->with('message','Presciption added Successfully');
    }

    public function view($id)
    {
        $prescription = Prescription::with('user','patient')->findOrFail($id);
        $website = Website::latest()->first();
        $user_name = Prescription::with('user')->where('user_id', auth()->id())->first();

        $member_data = Prescription::with('patient')
              ->where('member_id', $prescription->member_id)
              ->first();

        return view('backend.pages.presciption.view', compact( 'website','user_name','member_data','prescription'));
    }
    public function edit($id)
    {

        $website = Website::latest()->first();
        $members =PatientProfile::orderBy('id', 'DESC')->get();
        $all_products = Product::where('status','1')->orderBy('id','DESC')->get();
        $prescription = Prescription::findOrFail($id);

        return view('backend.pages.presciption.edit', compact('prescription', 'website','members','all_products'));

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
        $presciptions = Prescription::find($id);


        $presciptions->blood_group = $request->input('blood_group');
        $presciptions->mfi = $request->input('mfi');
        $presciptions->community = $request->input('community');
        $presciptions->height = $request->input('height');
        $presciptions->weight = $request->input('weight');
        $presciptions->test = $request->input('test');

        $presciptions->cc = $request->input('cc');
        $presciptions->bp = $request->input('bp');
        $presciptions->pulse = $request->input('pulse');
        $presciptions->fm = $request->input('fm');
        $presciptions->advice = $request->input('advice');
        $presciptions->next_weak = $request->input('next_weak');
        $presciptions->type = $request->input('type');


        $presciptions->dm = $request->input('dm');
        $presciptions->htn = $request->input('htn');
        $presciptions->kd = $request->input('kd');
        $presciptions->cvd = $request->input('cvd');
        $presciptions->nc = $request->input('nc');
        $presciptions->imd = $request->input('imd');

        $product_id =trim(implode("|",$request->product_id),"|");
        $presciptions->product_id = $product_id;

        $time =trim(implode("|",$request->time),"|");
        $presciptions->time = $time;

        $days =trim(implode("|",$request->days),"|");
        $presciptions->days = $days;

        $comments =trim(implode("|",$request->comments),"|");
        $presciptions->comments = $comments;

        $presciptions->member_id = $request->input('member_id');
        $presciptions->user_id = $request->input('user_id');

        $presciptions->save();

        return redirect()->back()->with('warning','Presciption updated Successfully');
    }

    public function destroy($id)
    {

        $prescription = Prescription::find($id);
        $prescription->delete();

        return redirect()->back()->with('error','Prescription deleted Successfully!');
    }
}
