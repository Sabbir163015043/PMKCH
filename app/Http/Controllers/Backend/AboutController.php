<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $about = About::latest()->first();
        return view('backend.pages.about.edit', compact('about'));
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
        $about = About::find($id);
        return view('backend.pages.about.edit', compact('about'));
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
        $about = About::find($id);
        $about->title = $request->title;
        $about->main_title = $request->main_title;
        $about->title_two = $request->title_two;
        $about->short_description = $request->short_description;
        $about->short_description_two = $request->short_description_two;
        $about->long_description = $request->long_description;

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
        $image_two = $request->file('image_two');
        if(isset($image_two)){
            $image_two_name = Str::random(20);
            $image_two_ext = strtolower($image_two->getClientOriginalExtension());
            $image_two_full_name = $image_two_name.'.'.$image_two_ext;
            $image_two_upload_path = 'backend/img/about/';
            $image_two_image_two_url = $image_two_upload_path.$image_two_full_name;
            $image_two_success = $image_two->move($image_two_upload_path, $image_two_full_name);
            if ($image_two_success) {
                $old_feature_img_path = $about->image_two;
                if(file_exists($old_feature_img_path)){
                    unlink($old_feature_img_path);
                }
                $about->image_two = $image_two_image_two_url;
            }
        }

        $about->save();
        
        return redirect('admin/about')->with('message','About updated Successfully');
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
