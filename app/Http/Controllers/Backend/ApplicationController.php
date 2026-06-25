<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Backend\Application;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();

        return view('frontend.pages.application', compact('website'));
    }

    public function store(Request $request)
    {

        $applications = new Application();
        $applications->name = $request->input('name');
        $applications->organization = $request->input('organization');
        $applications->date = $request->input('date');
        $applications->experience = $request->input('experience');
        $applications->email = $request->input('email');
        $applications->phone = $request->input('phone');
        $applications->address = $request->input('address');
        $applications->subject = $request->input('subject');
        
        $resume = $request->file('resume');
            
         if(isset($resume)){
            $resume_name = Str::random(20);
            $resume_ext = strtolower($resume->getClientOriginalExtension());
            $resume_full_name = $resume_name.'.'.$resume_ext;
            $resume_upload_path = 'backend/application/Resume/';
            $resume_url = $resume_upload_path.$resume_full_name;
            $resume_success = $resume->move($resume_upload_path, $resume_full_name);
            $applications->resume = $resume_url;
        }

        $applications->save();
        return redirect()->back()->with('message','Application Submitted Successfully ....... Thank You.........');
    }

     public function view()
    {
        $website = Website::latest()->first();
        $applications = Application::orderBy('id','DESC')->get();

        return view('backend.pages.application.index', compact('website','applications'));
    }

    public function destroy($id)
    {
        
        $applications = Application::find($id);
        $applications->delete();

        return redirect()->back()->with('error','Application Data Deleted Successfully!');
    }
}
