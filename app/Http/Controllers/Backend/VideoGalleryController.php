<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\VideoGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Admin\Website;

class VideoGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $videos = VideoGallery::all();
        $categorys = Category::all();
        return view('backend.pages.video-gallery.index', compact('videos', 'categorys', 'website'));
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
        $validatedData = $request->validate([
            'category_id' => 'required',
            'video_id' => 'required',
        ]);

        $video_gallery = new VideoGallery();
        $video_gallery->category_id = $request->category_id;
        $video_gallery->video_id = $request->video_id;
        $video_gallery->slug = Str::slug($request->input('video_id'));
        $video_gallery->status = $request->status;

        $image = $request->file('thumbnail_image');
        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/video_gallery/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $video_gallery->thumbnail_image = $image_image_url;
                $video_gallery_insert = $video_gallery->save();
                if ($video_gallery_insert) {
                    return redirect()->back()->with('message','Video added Successfully');
                }else{
                    return redirect()->back()->with('error','Video dose not added!');
                }
            }else{
                return redirect()->back()->with('error','Video not store to folder!');
            }
        }else{
            $video_gallery_insert = $video_gallery->save();
            if ($video_gallery_insert) {
                return redirect()->back()->with('message','Video added Successfully');
            }else{
                return redirect()->back()->with('error','Video dose not added!');
            }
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
        $validatedData = $request->validate([
            'category_id' => 'required',
            'video_id' => 'required',
        ]);

        $data = array();
        $data['category_id'] = $request->input('category_id');
        $data['video_id'] = $request->input('video_id');
        $data['slug'] = Str::slug($request->input('video_id'));
        $data['status'] = $request->input('status');

        $image = $request->file('thumbnail_image');
        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/video_gallery/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $data['thumbnail_image'] = $image_image_url;

                $old_img = DB::table('video_galleries')->where('id', $id)->first();
                $old_feature_img_path = $old_img->thumbnail_image;

                if($old_feature_img_path){
                    $old_feature_img_dlt = unlink($old_feature_img_path);
                    if ($old_feature_img_dlt) {
                        $update_user = DB::table('video_galleries')->where('id', $id)->update($data);
                        if ($update_user) {
                            return redirect()->back()->with('message','Video upadated Successfully!');
                        }else{
                            return redirect()->back()->with('error','Video dose not updated!');
                        }
                    }else{
                        return redirect()->back()->with('error','Old video dose not deleted!');
                    }
                }else{
                    return redirect()->back()->with('error','Have img error!');
                }
            }else{
                return redirect()->back()->with('error','Video not store to folder!');
            }
        }else{
            $update_user = DB::table('video_galleries')->where('id', $id)->update($data);
            if ($update_user) {
                return redirect()->back()->with('message','Video upadated Successfully!');
            }else{
                return redirect()->back()->with('error','Video dose not updated!');
            }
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
        $old_img = DB::table('video_galleries')->where('id', $id)->first();
        $old_img_path = $old_img->thumbnail_image;
        if($old_img_path){
            unlink($old_img_path);
            $delete = DB::table('video_galleries')->where('id', $id)->delete();
            if($delete){
                return redirect()->back()->with('message','Video deleted Successfully!');
            }else{
                return redirect()->back()->with('error','Have some errors!!');
            }
        }else{
            return redirect()->back()->with('error','Have some errors!!');
        }
    }
}
