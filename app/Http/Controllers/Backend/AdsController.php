<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Ads;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {       
        $ads = Ads::orderBy('id', 'DESC')->get();
        $website = Website::latest()->first();
        return view('backend.pages.website.ad', compact('ads', 'website'));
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
            'title' => 'required|max:200'
        ]);

        $ads = new Ads();

        $ads->title = $request->input('title');
        $ads->slug = Str::slug($request->input('title'));
        $ads->note = $request->input('note');
        $ads->link = $request->input('link');
        $ads->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/ads/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $ads->image = $image_url;
        }

        $ads->save();
        return redirect()->back()->with('message','Ads added Successfully');
    }

    public function update(Request $request, $id)
    {

            $ads = Ads::find($id);
            $ads->title = $request->input('title');
            $ads->slug = Str::slug($request->input('title'));
            $ads->note = $request->input('note');
            $ads->link = $request->input('link');
            $ads->status = $request->input('status');

            $image = $request->file('image');

            if(isset($image)){
                if(file_exists($ads->image)){
                    unlink($ads->image);
                }
                $image_name = Str::random(20);
                $image_ext = strtolower($image->getClientOriginalExtension());
                $image_full_name = $image_name.'.'.$image_ext;
                $image_upload_path = 'backend/img/ads/';
                $image_url = $image_upload_path.$image_full_name;
                $image_success = $image->move($image_upload_path, $image_full_name);
                $ads->image = $image_url;
            }

            $ads->save();
            return redirect()->back()->with('warning','Ads updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
        $ads = Ads::find($id);
        $ads->delete();

        return redirect()->back()->with('error','Ads deleted Successfully!');
    }
}
