<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Career;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CareerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       
        $website = Website::latest()->first();
        $careers = Career::orderBy('id', 'DESC')->get();
        return view('backend.pages.career.index', compact('careers', 'website'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.pages.career.postcreate');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $careers = new Career();
        $careers->post_name = Str::ucfirst($request->input('post_name'));
        $careers->slug = Str::slug($request->input('post_name'));
        $careers->location = $request->input('location');
        $careers->qualification = $request->input('qualification');
        $careers->details = $request->input('details');
        $careers->deadline = $request->input('deadline');
        $careers->details = $request->input('details');
        $careers->status = $request->input('status');
        
        $image = $request->file('image');
            
         if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/careers/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $careers->image = $image_url;
        }

        $careers->save();
        return redirect()->back()->with('message','Career added Successfully');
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
        
        $website = Website::latest()->first();
        $career = DB::table('careers')->where('id', $id)->first();      
        return view('backend.pages.career.postupdate', compact('career', 'website'));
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
        $careers = Career::find($id);
        $careers->post_name = Str::ucfirst($request->input('post_name'));
        $careers->slug = Str::slug($request->input('post_name'));
        $careers->location = $request->input('location');
        $careers->qualification = $request->input('qualification');
        $careers->details = $request->input('details');
        $careers->deadline = $request->input('deadline');
        $careers->details = $request->input('details');
        $careers->status = $request->input('status');
            
        $image = $request->file('image');

            if(isset($image)){
                if(file_exists($careers->image)){
                    unlink($careers->image);
                }
                $image_name = Str::random(20);
                $image_ext = strtolower($image->getClientOriginalExtension());
                $image_full_name = $image_name.'.'.$image_ext;
                $image_upload_path = 'backend/img/careers/';
                $image_url = $image_upload_path.$image_full_name;
                $image_success = $image->move($image_upload_path, $image_full_name);
                $careers->image = $image_url;
            }

            $careers->save();
            return redirect()->back()->with('warning','Career updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       
        $careers = Career::find($id);
        $careers->delete();

        return redirect()->back()->with('error','Career deleted Successfully!');
    }
}
