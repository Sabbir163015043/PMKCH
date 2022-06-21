<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Category;
use App\Models\Admin\Website;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $categorys = ServiceCategory::all();
        return view('backend.pages.service.category', compact('categorys', 'website'));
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
            'cat_name' => 'required|unique:service_categories|max:100',
        ],[
            'cat_name.required'=> 'Please give a unique category name.'
        ]);

        $category = new ServiceCategory();

        $category->parent_cat = $request->input('parent_cat');
        $category->cat_name = Str::ucfirst($request->input('cat_name'));
        $category->slug = Str::slug($request->input('cat_name'));
        $category->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/service_category/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $category->image = $image_image_url;                
        }

        $category->save();
        return redirect()->back()->with('message','Category added Successfully');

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
        $post = DB::table('posts')->where('id', $id)->first();
        $categorys = Category::all();
        return view('backend.pages.post.postupdate', compact('post', 'website','categorys'));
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

        $request->validate([
            'cat_name' => 'required|max:100',
        ],[
            'cat_name.required'=> 'Please give a unique category name.'
        ]);

        $category = ServiceCategory::find($id);

        $category->parent_cat = $request->input('parent_cat');
        $category->cat_name = Str::ucfirst($request->input('cat_name'));
        $category->slug = Str::slug($request->input('cat_name'));
        $category->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $old_feature_img_path = $category->image;
            if(file_exists($old_feature_img_path)){
                unlink($old_feature_img_path);
            }
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/service_category/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $category->image = $image_image_url;                
        }

        $category->save();
        return redirect()->back()->with('message','Category update Successfully');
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
