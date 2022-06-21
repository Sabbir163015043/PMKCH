<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use App\Models\Admin\District;
use App\Models\Admin\Division;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Blog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $blogs = Blog::orderBy('id', 'DESC')->get();
        $divisions = Division::all();
        return view('backend.pages.blog.index', compact('blogs', 'website','divisions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $website = Website::latest()->first();
        $divisions = Division::all();
        $districts = District::all();
        return view('backend.pages.blog.postcreate', compact( 'website','divisions','districts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $validatedData = $request->validate([
            
        //     'title' => 'required|min:3|max:255',
        //     'details' => 'required',
        //     'feature_image' => 'required',
        // ]);

        $blog = new Blog();
        // $post->cat_id = $request->input('cat_id');
        $blog->title = Str::ucfirst($request->input('title'));
        $blog->slug = Str::slug($request->input('title'));
        $blog->short_description = $request->input('short_description');
        $blog->details = $request->input('details');
        $blog->meta_keyword = $request->input('meta_keyword');
        $blog->meta_description = $request->input('meta_description');
        $blog->post_date = date('d-M-y');
        date_default_timezone_set("Asia/Dhaka");
        $blog->post_time = date("g:i a");
        $blog->user_id = Auth::id();
        $blog->status = '1';
            
        $feature_image = $request->file('image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/blog/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $blog->image = $feature_image_image_url;
                $post_insert = $blog->save();
                if ($post_insert) {
                    return redirect('/admin/post-blog')->with('message','Blog added Successfully');
                }else{
                    return redirect()->back()->with('error','Blog dose not added!');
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
        $website = Website::latest()->first();
        $blog = DB::table('blogs')->where('id', $id)->first();
      
        return view('backend.pages.blog.postupdate', compact('blog', 'website'));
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
        // return $request;
        $validatedData = $request->validate([
            
            'title' => 'required|min:3|max:255',
            'details' => 'required',
        ]);

        $blog = Blog::find($id);
        $blog->title = Str::ucfirst($request->input('title'));
        $blog->slug = Str::slug($request->input('title'));
        $blog->short_description = $request->input('short_description');
        $blog->details = $request->input('details');
        $blog->meta_keyword = $request->input('meta_keyword');
        $blog->meta_description = $request->input('meta_description');
        $blog->post_date = date('d-M');
        date_default_timezone_set("Asia/Dhaka");
        $blog->post_time = date("g:i a");
        $blog->user_id = Auth::id();
        $blog->status = '1';
            
        $feature_image = $request->file('image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/blog/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $blog->image = $feature_image_image_url;
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }

        $post_insert = $blog->save();
        if ($post_insert) {
            return redirect('/admin/post-blog')->with('message','Post update Successfully');
        }else{
            return redirect()->back()->with('error','Post dose not added!');
        }


    }

    // Change news activity--------------
    public function post_activity(Request $request)
    {
        // return $request->user_id;
        $news = Blog::find($request->post_id);
        $news->status = $request->status;
        $news->save();

        // return response()->json(['success'=>'Status change successfully.']);
        return "Status change successfully.";
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Blog::find($id);
        $old_feature_img_path = $post->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $post->delete();

        return redirect()->back()->with('message','Blog deleted Successfully!');
    }
}

