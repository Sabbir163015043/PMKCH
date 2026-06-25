<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Support_Center;
use App\Models\Admin\Website;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AssignedIssueCenterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $supports = Support_Center::with([
                'user.branch'
                ])
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        $users = User::where('role_id', 2)->get();
        $website = Website::latest()->first();
        return view('backend.pages.support-center.assigned', compact('supports', 'website','users'));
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
        $support = Support_Center::with('user')
                                    ->where('user_id', Auth::id())
                                    ->where('id', $id)
                                    ->firstOrFail();
        $website = Website::latest()->first();

       return view('backend.pages.support-center.issue-details', compact('support', 'website'));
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
       $validatedData = $request->validate([

            'details' => 'required'
        ]);

        $support = Support_Center::find($id);
        $support->details = $request->input('details');
        $support->url = $request->input('url');
        $support->person = $request->input('person');
        $support->mobile_number = $request->input('mobile_number');
        $support->privacy = $request->input('privacy');
        $support->priority = $request->input('priority');
        $support->action = $request->input('action');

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
        return redirect()->back()->with('warning','Issue Action updated Successfully. Thank You!');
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

    public function list_view()
    {
        $supports = Support_Center:: with('user.branch')->orderBy('id', 'DESC')->get();
        $website = Website::latest()->first();
        $users = User::all();
        return view('backend.pages.support-center.all', compact('supports', 'website','users'));
    }
    public function list_view_details($id)
    {
        $support = Support_Center::with('user.branch')->where('id', $id)->first();
        $website = Website::latest()->first();

       return view('backend.pages.support-center.issue-details', compact('support', 'website'));
    }
}
