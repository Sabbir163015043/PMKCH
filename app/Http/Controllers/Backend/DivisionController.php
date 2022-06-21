<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Division;
use App\Models\Admin\Category;
use App\Models\Admin\District;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $divisions = Division::all();
        return view('backend.pages.blog.index', compact('divisions', 'website'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $website = Website::latest()->first();
        $categorys = Category::all();
        $divisions = Division::all();
        $districts = District::all();
        return view('backend.pages.blog.postcreate', compact('categorys', 'website','divisions','districts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            
            // 'title' => 'required|min:3|max:255',
            // 'details' => 'required',
            // 'feature_image' => 'required',
        ]);

        $division = new Division();
        // $post->cat_id = $request->input('cat_id');
        $division->div_name = Str::ucfirst($request->input('div_name'));
        // $division->slug = Str::slug($request->input('div_name'));
        $division->detail = $request->input('detail');
        $division->meta_keyword = $request->input('meta_keyword');
        $division->meta_description = $request->input('meta_description');
        $division->post_date = date('d-M-Y');
        date_default_timezone_set("Asia/Dhaka");
        $division->post_time = date("g:i a");
        $division->user_id = Auth::id();
        $division->status = '1';

        $feature_image = $request->file('feature_image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/post/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $division->image = $feature_image_image_url;
                $post_insert = $division->save();
                if ($post_insert) {
                    return redirect('admin/blog')->with('message','Post added Successfully');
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
            'div_name' => 'required|max:100',
        ],[
            'div_name.required'=> 'Please give a unique division name.'
        ]);

        $data = array();

        $data['div_name'] = Str::ucfirst($request->input('div_name'));
        $data['slug'] = Str::slug($request->input('div_name'));

        $update = DB::table('divisions')->where('id', $id)->update($data);

        if($update){
            return redirect()->back()->with('message','Division updated Successfully!');
        }else{
            return redirect()->back()->with('error','Division dose not updated Successfully!');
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
