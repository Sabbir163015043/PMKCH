<?php

namespace App\Http\Controllers;
use App\Models\About;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use App\Models\Admin\Division;
use App\Models\Admin\ImageGallery;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Blog;
use App\Models\Admin\Slider;
use App\Models\Admin\Post;
use App\Models\Services;
use App\Models\ServicePostCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $website = Website::latest()->first();
        $services = Services::latest()->get();
        return view('backend.pages.service.service',compact('website','services'));
    }

    public function create()
    {
        $website = Website::latest()->first();
        return view('backend.pages.service.postcreate',compact('website'));
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            
            'title' => 'required|min:3|max:255',
            'details' => 'required',
            'image' => 'required',
        ]);

        $services = new Services();
        // $post->cat_id = $request->input('cat_id');
        $services->title = Str::ucfirst($request->input('title'));
        $services->slug = Str::slug($request->input('title'));
        $services->short_description = $request->input('short_description');
        $services->details = $request->input('details');
        $services->meta_keyword = $request->input('meta_keyword');
        $services->meta_description = $request->input('meta_description');
        $services->post_date = date('d-M-y');
        date_default_timezone_set("Asia/Dhaka");
        $services->post_time = date("g:i a");
        // $services->user_id = Auth::id();
        // $services->status = '1';
       
        $feature_image = $request->file('image');
        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/service/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $services->image = $feature_image_image_url;
                $services_insert = $services->save();
                if ($services_insert) {
                    return redirect('/admin/service-post')->with('message','Service added Successfully');
                }else{
                    return redirect()->back()->with('error','Service dose not added!');
                }
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }else{
            return redirect()->back()->with('error','Have some different error!');
        }
    }
   
public function edit($id)
{
    $website = Website::latest()->first();
    $services = Services::latest()->first();
    return view('backend.pages.service.postupdate',compact('website','services'));

}
public function update(Request $request, $id)
    {
        // return $request;
        $validatedData = $request->validate([
            
            'title' => 'required|min:3|max:255',
            'details' => 'required',
        ]);

        $services = Services::find($id);
        // $post->cat_id = $request->input('cat_id');
        $services->title = Str::ucfirst($request->input('title'));
        $services->slug = Str::slug($request->input('title'));
        $services->short_description = $request->input('short_description');
        $services->details = $request->input('details');
        $services->meta_keyword = $request->input('meta_keyword');
        $services->meta_description = $request->input('meta_description');
        $services->post_date = date('d-M-y');
        date_default_timezone_set("Asia/Dhaka");
        $services->post_time = date("g:i a");
        // $services->user_id = Auth::id();
        // $services->status = '1';
        $feature_image = $request->file('image');
        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/service/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $services->image = $feature_image_image_url;
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }

        $services_insert = $services->save();
        if ($services_insert) {
            return redirect('/admin/service-post')->with('message','Services update Successfully');
        }else{
            return redirect()->back()->with('error','Services dose not added!');
        }
    }
public function destroy($id)
{
    $services = Services::find($id);
    $old_feature_img_path = $services->image;
    if(file_exists($old_feature_img_path)){
        unlink($old_feature_img_path);
    }

    $services->delete();

    return redirect()->back()->with('message','Service Post deleted Successfully!');
}


public function service()
{
    // $services = Services::latest()->limit(8)->paginate(8);
    $services = Services::orderBy('id','DESC')->limit(12)->get();
   

    return view('frontend.pages.services',compact('services'));
}
public function servicedetail($slug)
{
    $services = Services::find($slug);
    $services = Services::where('slug', $slug)->first();

    return view('frontend.pages.service-details',compact('services'));
}




}
