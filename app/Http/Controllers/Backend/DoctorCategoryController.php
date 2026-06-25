<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DoctorCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $categorys = Category::orderBy('id', 'DESC')->get();
        return view('backend.pages.pmkh-profile.category', compact('categorys', 'website'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cat_name' => 'required|unique:categories|max:100',
        ],[
            'cat_name.required'=> 'Please give a unique category name.'
        ]);

        $category = new Category();

        $category->parent_cat = $request->input('parent_cat');
        $category->cat_name = Str::ucfirst($request->input('cat_name'));
        $category->slug = Str::slug($request->input('cat_name'));
        $category->number = $request->input('number');
        $category->status = $request->input('status');

        $category->save();

        return redirect()->back()->with('message','Doctor Category added Successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'cat_name' => 'required|max:100',
        ],[
            'cat_name.required'=> 'Please give a unique category name.'
        ]);

        $data = array();

        $data['parent_cat'] = $request->input('parent_cat');
        $data['cat_name'] = Str::ucfirst($request->input('cat_name'));
        $data['slug'] = Str::slug($request->input('cat_name'));
        $data['number'] = $request->input('number');
        $data['status'] = $request->input('status');

        $update = DB::table('categories')->where('id', $id)->update($data);

        if($update){
            return redirect()->back()->with('warning','Doctor Category updated Successfully!');
        }else{
            return redirect()->back()->with('error','Doctor Category dose not updated Successfully!');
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
        //
    }
}
