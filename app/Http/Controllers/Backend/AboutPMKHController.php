<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aboutpmkh;
use Illuminate\Support\Str;

class AboutPMKHController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $abouts = Aboutpmkh::latest()->first();
        return view('backend.pages.extra.about', compact('abouts'));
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
        // return $request;
        $about = Aboutpmkh::find($id);

        $about->title = $request->title;
        $about->slug = Str::slug($request->input('title'));
        $about->mission = $request->mission;
        $about->vision = $request->vision;
        $about->details = $request->details;
        $about->t_department = $request->t_department;
        $about->t_doctors = $request->t_doctors;
        $about->t_nurse = $request->t_nurse;
        $about->t_patient = $request->t_patient;

        $image = $request->file('image');
        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/about/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $old_feature_img_path = $about->image;
                if(file_exists($old_feature_img_path)){
                    unlink($old_feature_img_path);
                }
                $about->image = $image_image_url;
            }
        }
        $image_2 = $request->file('image_2');
        if(isset($image_2)){
            $image_2_name = Str::random(20);
            $image_2_ext = strtolower($image_2->getClientOriginalExtension());
            $image_2_full_name = $image_2_name.'.'.$image_2_ext;
            $image_2_upload_path = 'backend/img/about/';
            $image_2_image_two_url = $image_2_upload_path.$image_2_full_name;
            $image_2_success = $image_2->move($image_2_upload_path, $image_2_full_name);
            if ($image_2_success) {
                $old_feature_img_path = $about->image_2;
                if(file_exists($old_feature_img_path)){
                    unlink($old_feature_img_path);
                }
                $about->image_2 = $image_2_image_two_url;
            }
        }

        $about->save();
        
        return redirect()->back()->with('message','About updated Successfully');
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
