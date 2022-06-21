<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $categorys = Category::all();
        return view('backend.pages.category.index', compact('categorys', 'website'));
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
            'cat_name' => 'required|unique:categories|max:100',
        ],[
            'cat_name.required'=> 'Please give a unique category name.'
        ]);

        $category = new Category();

        $category->parent_cat = $request->input('parent_cat');
        $category->cat_name = Str::ucfirst($request->input('cat_name'));
        $category->slug = Str::slug($request->input('cat_name'));
        $category->status = $request->input('status');

        $category->save();

        return redirect()->route('admin.category')->with('message','Category added Successfully');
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
        $request->validate([
            'cat_name' => 'required|max:100',
        ],[
            'cat_name.required'=> 'Please give a unique category name.'
        ]);

        $data = array();

        $data['parent_cat'] = $request->input('parent_cat');
        $data['cat_name'] = Str::ucfirst($request->input('cat_name'));
        $data['slug'] = Str::slug($request->input('cat_name'));
        $data['status'] = $request->input('status');

        $update = DB::table('categories')->where('id', $id)->update($data);

        if($update){
            return redirect()->route('admin.category')->with('message','Category updated Successfully!');
        }else{
            return redirect()->route('admin.category')->with('error','Category dose not updated Successfully!');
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
