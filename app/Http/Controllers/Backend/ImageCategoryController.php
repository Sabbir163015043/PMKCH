<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\ImageCat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImageCategoryController extends Controller
{
    
    public function index()
    {
        $website = Website::latest()->first();
        $categorys = ImageCat::orderBy('id', 'DESC')->get();
        return view('backend.pages.gallery.category', compact('categorys', 'website'));
    }

    public function store(Request $request)
    {

        $category = new ImageCat();

        $category->cat_name = Str::ucfirst($request->input('cat_name'));
        $category->slug = Str::slug($request->input('cat_name'));
        $category->status = $request->input('status');

        $category->save();

        return redirect()->back()->with('message','Image Category added Successfully');
    }

    public function update(Request $request, $id)
    {
        $data = array();
        $data['cat_name'] = Str::ucfirst($request->input('cat_name'));
        $data['slug'] = Str::slug($request->input('cat_name'));
        $data['status'] = $request->input('status');

        $update = DB::table('image_cats')->where('id', $id)->update($data);

        if($update){
            return redirect()->back()->with('warning','Image Category updated Successfully!');
        }else{
            return redirect()->route()->with('error','Category dose not updated Successfully!');
        }
    }
}
