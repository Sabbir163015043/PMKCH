<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Division;
use App\Models\Admin\District;
use App\Models\ServiceCategory;
use App\Models\ServicePostCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ServicePostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $service_categories = ServiceCategory::all();
        $service_posts = ServicePostCategory::all();
        return view('backend.pages.service.service',compact('website','service_categories','service_posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $website = Website::latest()->first();        
        $service_categories = ServiceCategory::all();
        return view('backend.pages.service.postcreate', compact('service_categories', 'website'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return $request;
        $validatedData = $request->validate([
            
            'title' => 'required|min:3|max:255',
            'details' => 'required',
            'feature_image' => 'required',
        ]);

        $post = new ServicePostCategory();
        // $post->cat_id = $request->input('cat_id');
        $post->title = Str::ucfirst($request->input('title'));
        $post->slug = Str::slug($request->input('title'));
        $post->short_description = $request->input('short_description');
        $post->details = $request->input('details');
        $post->meta_keyword = $request->input('meta_keyword');
        $post->meta_description = $request->input('meta_description');
        $post->post_date = date('d-M-Y');
        date_default_timezone_set("Asia/Dhaka");
        $post->post_time = date("g:i a");
        $post->user_id = Auth::id();
        $post->status = '1';

        $feature_image = $request->file('image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/post/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $post->image = $feature_image_image_url;
                $post_insert = $post->save();
                if ($post_insert) {
                    return redirect('admin/post')->with('message','Post added Successfully');
                }else{
                    return redirect()->back()->with('error','Post dose not added!');
                }
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }else{
            return redirect()->back()->with('error','Have some different error!');
        }
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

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
        $post = DB::table('service_post_categories')->where('id', $id)->first();
        $categorys = ServiceCategory::all();
        return view('backend.pages.service.postupdate', compact('post', 'website','categorys'));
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
        $validatedData = $request->validate([
         
            'title' => 'required|min:3|max:255',
            'details' => 'required',
        ]);

        $post = ServicePostCategory::find($id);
        // $post->cat_id = $request->input('cat_id');
        $post->title = Str::ucfirst($request->input('title'));
        $post->slug = Str::slug($request->input('title'));
        $post->short_description = $request->input('short_description');
        $post->details = $request->input('details');
        $post->meta_keyword = $request->input('meta_keyword');
        $post->meta_description = $request->input('meta_description');
        $post->post_date = date('d-M-Y');
        date_default_timezone_set("Asia/Dhaka");
        $post->post_time = date("g:i a");
        $post->user_id = Auth::id();
        $post->status = $request->input('status');
        $post_insert = $post->save();
        if ($post_insert) {
            return redirect('admin/service-post')->with('message','Post Update Successfully');
        }else{
            return redirect()->back()->with('error','Post dose not added!');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = ServicePostCategory::find($id);
        $old_feature_img_path = $post->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $post->delete();

        return redirect()->back()->with('message','Post deleted Successfully!');
    }
    }

