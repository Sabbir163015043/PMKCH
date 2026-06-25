<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Support_Center;
use App\Models\Admin\Website;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SupportCenterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $supports = Support_Center::with('user.branch')
                ->where('user_cre', Auth::id())
                ->orderBy('id', 'DESC')
                ->get();

        $users = User::where('role_id', 2)->get();
        $website = Website::latest()->first();
        return view('backend.pages.support-center.my-issue', compact('supports', 'website','users'));
    }

    public function store(Request $request)
    {

         $validatedData = $request->validate([

            'details' => 'required'
        ]);

        $supports = new Support_Center();
        $supports->user_cre = Auth::id();
        $supports->user_id = $request->input('user_id');
        $supports->details = $request->input('details');
        $supports->url = $request->input('url');
        $supports->person = $request->input('person');
        $supports->mobile_number = $request->input('mobile_number');
        $supports->privacy = $request->input('privacy');
        $supports->priority = $request->input('priority');
        $file = $request->file('file');

        if(isset($file)){
            $file_name = Str::random(20);
            $file_ext = strtolower($file->getClientOriginalExtension());
            $file_full_name = $file_name.'.'.$file_ext;
            $file_upload_path = 'backend/Issue/Issue_file/';
            $file_url = $file_upload_path.$file_full_name;
            $file_success = $file->move($file_upload_path, $file_full_name);
            $supports->file = $file_url;
        }

        $supports->save();
        return redirect()->back()->with('message','Your Issue Submitted Successfully. Thank You.....');
    }

    public function show($id)
    {

        $support = Support_Center::with('user.branch')
                                    ->where('user_cre', Auth::id())
                                    ->where('id', $id)
                                    ->firstOrFail();
        $users = User::where('role_id', 2)->first();
        $website = Website::latest()->first();

       return view('backend.pages.support-center.issue-details', compact('support', 'website','users'));
    }

    public function edit($id)
    {
        //
    }
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([

            'details' => 'required'
        ]);

        $support = Support_Center::find($id);
        $support->user_cre = Auth::id();
        $support->user_id = $request->input('user_id');
        $support->details = $request->input('details');
        $support->url = $request->input('url');
        $support->person = $request->input('person');
        $support->mobile_number = $request->input('mobile_number');
        $support->privacy = $request->input('privacy');
        $support->priority = $request->input('priority');

        $file = $request->file('file');

        if(isset($file)){
            if(file_exists($support->file)){
                unlink($support->file);
            }
            $file_name = Str::random(20);
            $file_ext = strtolower($file->getClientOriginalExtension());
            $file_full_name = $file_name.'.'.$file_ext;
            $file_upload_path = 'backend/Issue/Issue_file/';
            $file_url = $file_upload_path.$file_full_name;
            $file_success = $file->move($file_upload_path, $file_full_name);
            $support->file = $file_url;
        }


        $support->save();
        return redirect()->back()->with('warning','Issue updated Successfully');
    }
    public function destroy($id)
    {
        $supports = Support_Center::find($id);
        $supports->delete();

        return redirect()->back()->with('error','Your Issue deleted Successfully!');
    }
}
