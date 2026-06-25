<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Slider;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sliders = Slider::orderBy('id', 'DESC')->get();
        $website = Website::latest()->first();
        return view('backend.pages.website.slider', compact('sliders', 'website'));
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

        $data = array();
        $slider = new Slider();
        $slider->text = Str::ucfirst($request->input('text'));
        $slider->paragraph = Str::ucfirst($request->input('paragraph'));
        $slider->link = $request->input('link');
        $slider->status = $request->input('status');

        $image = $request->file('image');
        if ($image) {
            $image_name = Str::random(20);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$ext;
            $upload_path = 'backend/img/slider/';
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path, $image_full_name);
            if ($success) {
                $slider->image = $image_url;
                $slider_insert = $slider->save();
                if ($slider_insert) {
                    return redirect()->route('admin.slider')->with('message','Banner added Successfully');
                }else{
                    return redirect()->route('admin.slider')->with('error','Banner dose not added!');
                }
            }else{
                return redirect()->route('admin.slider')->with('error','Image not store to folder!');
            }
        }else{
            return redirect()->route('admin.slider')->with('error','May be image selection problem!');
        }
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::find($id);        
        $slider->text = $request->input('text');
        $slider->paragraph = $request->input('paragraph');
        $slider->link = $request->input('link');
        $slider->status = $request->input('status');

        $image = $request->file('image');
        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/doctor/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $old_feature_img_path = $slider->image;
                if(file_exists($old_feature_img_path)){
                    unlink($old_feature_img_path);
                }
                $slider->image = $image_image_url;
            }
        }

        $slider->save();
        return redirect()->back()->with('warning','Slider updated Successfully....');
    }

    public function destroy($id)
    {
        $old_img = DB::table('sliders')->where('id', $id)->first();
        $old_img_path = $old_img->image;
        if($old_img_path){
            if(file_exists($old_img_path)){
                unlink($old_img_path);
            }
            $delete = DB::table('sliders')->where('id', $id)->delete();
            if($delete){
                return redirect()->route('admin.slider')->with('warning','Slider deleted Successfully!');
            }else{
                return redirect()->route('admin.slider')->with('error','Have some errors!!');
            }
        }else{
            $delete = DB::table('sliders')->where('id', $id)->delete();
            if($delete){
                return redirect()->route('admin.slider')->with('message','Slider deleted Successfully!');
            }else{
                return redirect()->route('admin.slider')->with('error','Have some errors!!');
            }
        }
    }
}
