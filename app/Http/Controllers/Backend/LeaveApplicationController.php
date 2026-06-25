<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\LeaveApllication;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LeaveApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $leaves = LeaveApllication::with('user.branch')
                                    ->where('user_id', Auth::id())
                                    ->orderBy('id', 'DESC')
                                    ->get();
        $website = Website::latest()->first();
        return view('backend.pages.humman-resourse.leave', compact('leaves', 'website'));
    }
    public function index_all()
    {
       $leaves = LeaveApllication::with('user.branch')->orderBy('id', 'DESC')
                                    ->get();
        $website = Website::latest()->first();
        return view('backend.pages.humman-resourse.all-leave', compact('leaves', 'website'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $leaves = LeaveApllication::with('user')
                                    ->where('user_id', Auth::id())
                                    ->where('id', $id)
                                    ->firstOrFail();
        $website = Website::latest()->first();
       return view('backend.pages.humman-resourse.leave-view', compact('leaves', 'website'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([

            'details' => 'required',
            'title' => 'required',
            'days' => 'required',
            'start' => 'required',
            'end' => 'required'
        ]);

        $leaves = new LeaveApllication();
        $leaves->user_id = $request->input('user_id');
        $leaves->title = $request->input('title');
        $leaves->days = $request->input('days');
        $leaves->details = $request->input('details');
        $leaves->status = 'Pending';
        $leaves->start = $request->input('start');
        $leaves->end = $request->input('end');
        $file = $request->file('file');

        if(isset($file)){
            $file_name = Str::random(20);
            $file_ext = strtolower($file->getClientOriginalExtension());
            $file_full_name = $file_name.'.'.$file_ext;
            $file_upload_path = 'backend/leaves/leaves_file/';
            $file_url = $file_upload_path.$file_full_name;
            $file_success = $file->move($file_upload_path, $file_full_name);
            $leaves->file = $file_url;
        }

        $leaves->save();

        return redirect()->back()->with('message','Your Application Submitted Successfully. Thank You.....');
    }

    public function update(Request $request, $id)
    {
        $leaves = LeaveApllication::find($id);
        $leaves->title = $request->input('title');
        $leaves->days = $request->input('days');
        $leaves->details = $request->input('details');
        $leaves->start = $request->input('start');
        $leaves->end = $request->input('end');
        $leaves->status = $request->input('status');
        $file = $request->file('file');

        if(isset($file)){
            if(file_exists($leaves->file)){
                unlink($leaves->file);
            }
            $file_name = Str::random(20);
            $file_ext = strtolower($file->getClientOriginalExtension());
            $file_full_name = $file_name.'.'.$file_ext;
            $file_upload_path = 'backend/Issue/Issue_file/';
            $file_url = $file_upload_path.$file_full_name;
            $file_success = $file->move($file_upload_path, $file_full_name);
            $leaves->file = $file_url;
        }


        $leaves->save();
        return redirect()->back()->with('warning','Your Application updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $leaves = LeaveApllication::find($id);
        $leaves->delete();

        return redirect()->back()->with('error','Your Application deleted Successfully!');
    }
}
