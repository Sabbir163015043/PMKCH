<?php

namespace App\Http\Controllers\Backend;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use App\Models\Admin\District;
use App\Models\Admin\Division;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $posts = Post::orderBy('id', 'DESC')->get();
        $divisions = Division::all();
        return view('backend.pages.post.index', compact('posts', 'website','divisions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $website = Website::latest()->first();
        $categorys = Category::orderBy('id', 'DESC')->get();
        $divisions = Division::all();
        $districts = District::all();
        return view('backend.pages.post.postcreate', compact('categorys', 'website','divisions','districts'));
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
            
            'title' => 'required|min:3|max:255',
            'details' => 'required',
            'feature_image' => 'required',
        ]);

        $post = new Post();
        $post->cat_id = $request->input('cat_id');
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

        $feature_image = $request->file('feature_image');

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
        $divisions = Division::all();
        $districts = District::all();
        return view('backend.pages.post.postupdate', compact('post', 'website','categorys','divisions','districts'));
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

        $post = Post::find($id);
        // $post->cat_id = $request->input('cat_id');
        $post->title = Str::ucfirst($request->input('title'));
        $post->slug = Str::slug($request->input('title'));
        $post->short_description = $request->input('short_description');
        $post->details = $request->input('details');
        $post->meta_keyword = $request->input('meta_keyword');
        $post->meta_description = $request->input('meta_description');

        $feature_image = $request->file('feature_image');

        if(isset($feature_image)){
            $old_feature_img_path = $post->image;
            if(file_exists($old_feature_img_path)){
                unlink($old_feature_img_path);
            }
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/post/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $post->image = $feature_image_image_url;
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }

        $post_insert = $post->save();
        if ($post_insert) {
            return redirect('admin/post')->with('message','Post update Successfully');
        }else{
            return redirect()->back()->with('error','Post dose not added!');
        }


    }

    // Change news activity--------------
    public function post_activity(Request $request)
    {
        // return $request->user_id;
        $news = Post::find($request->post_id);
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
        $post = Post::find($id);
        $old_feature_img_path = $post->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $post->delete();

        return redirect()->back()->with('warning','Post deleted Successfully!');
    }
}
