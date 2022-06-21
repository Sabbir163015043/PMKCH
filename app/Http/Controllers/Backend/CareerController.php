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
            
        $careers->save();

        return redirect()->back()->with('message','Career Post added Successfully');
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
            
        $careers->save();

        return redirect()->back()->with('message','Career Post Update Successfully');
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

        return redirect()->back()->with('message','Career deleted Successfully!');
    }
}
