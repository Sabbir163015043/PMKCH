<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Admin\Website;
use App\Models\Backend\PatientProfile;

class MemberProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $members = PatientProfile::orderBy('id', 'DESC')->get();
        return view('backend.pages.tele-medcine.member', compact('website','members'));
    }

    public function store(Request $request)
    {
        $request->validate([
                'name' => 'required|max:200'
                ]);

        $members = new PatientProfile();

        $members->name = $request->input('name');
        $members->slug = Str::slug($request->input('name'));
        $members->nid = $request->input('nid');
        $members->phone = $request->input('phone');
        $members->card_number = $request->input('card_number');
        $members->age = $request->input('age');
        $members->sex = $request->input('sex');
        $members->status_member = $request->input('status_member');
        $members->marital_status = $request->input('marital_status');
        $members->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/members/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $members->image = $image_url;
        }

        $members->save();
        return redirect()->back()->with('message','Member added Successfully');
    }

    public function view($member_id)
    {
        $website = Website::latest()->first();
        // $members = PatientProfile::orderBy('id', 'DESC')->get();
         $member = PatientProfile::with('prescriptions')->findOrFail($member_id);
        return view('backend.pages.tele-medcine.view', compact('website', 'member'));
    }
    public function edit($id)
    {
        $website = Website::latest()->first();
        $member = DB::table('patient_profiles')->where('id', $id)->first();
        return view('backend.pages.tele-medcine.update-member', compact('website', 'member'));
    }


    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|max:200',
            'nid' => ['required', 'regex:/^(\d{10}|\d{17})$/']
        ], [
            'nid.regex' => 'NID must be either 10 or 17 digits.'
        ]);

        $members = PatientProfile::find($id);
        $members->name = $request->input('name');
        $members->slug = Str::slug($request->input('name'));
        $members->nid = $request->input('nid');
        $members->phone = $request->input('phone');
        $members->card_number = $request->input('card_number');
        $members->age = $request->input('age');
        $members->sex = $request->input('sex');
        $members->status_member = $request->input('status_member');
        $members->marital_status = $request->input('marital_status');
        $members->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            if(file_exists($members->image)){
                unlink($members->image);
            }
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/members/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $members->image = $image_url;
        }

        $members->save();
        return redirect()->back()->with('warning','Member updated Successfully');
    }

    public function destroy($id)
    {
        $members = PatientProfile::find($id);
        $members->delete();

        return redirect()->back()->with('error','Member deleted Successfully!');
    }
}
