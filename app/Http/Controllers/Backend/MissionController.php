<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Backend\Mission;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class MissionController extends Controller
{
    public function index()
    {
         $mission = Mission::latest()->first();
        return view('backend.pages.mission.index', compact('mission'));
    }

    public function edit($id)
    {
        $mission = Mission::find($id);
        return view('backend.pages.mission.edit', compact('mission'));
    }
    public function update(Request $request, $id)
    {
        $mission = Mission::find($id);
        $mission->title = $request->title;
        $mission->details = $request->details;

        $image = $request->file('image');
        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/mission/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $old_feature_img_path = $mission->image;
                if(file_exists($old_feature_img_path)){
                    unlink($old_feature_img_path);
                }
                $mission->image = $image_image_url;
            }
        }
        $image_two = $request->file('image_two');
        if(isset($image_two)){
            $image_two_name = Str::random(20);
            $image_two_ext = strtolower($image_two->getClientOriginalExtension());
            $image_two_full_name = $image_two_name.'.'.$image_two_ext;
            $image_two_upload_path = 'backend/img/mission/';
            $image_two_image_two_url = $image_two_upload_path.$image_two_full_name;
            $image_two_success = $image_two->move($image_two_upload_path, $image_two_full_name);
            if ($image_two_success) {
                $old_feature_img_path = $mission->image_two;
                if(file_exists($old_feature_img_path)){
                    unlink($old_feature_img_path);
                }
                $mission->image_two = $image_two_image_two_url;
            }
        }

        $mission->save();
        return redirect('admin/mission')->with('message','mission updated Successfully');
    }

    public function view()
    {
        $mission = Mission::latest()->first();
        // $service = ServicePostCategory::orderBy('id', 'ASC')->get();
        // $home_posts = Post::orderBy('id','DESC')->limit(12)->get();
        // $feature_image = ImageGallery::where('status', '1')->first();
        // $gallery = ImageGallery::where('status', '0')->limit('8')->get();
        return view('frontend.pages.mission', compact('mission'));
    }
}
