<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Backend\VideosGallery;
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
        $videos = VideosGallery::orderBy('id', 'DESC')->get();
        return view('backend.pages.gallery.video', compact('videos','website'));
    }

    public function store(Request $request)
    {
        
        $video_gallery = new VideosGallery();
        $video_gallery->title = $request->title;
        $video_gallery->slug = Str::slug($request->input('title'));
        $video_gallery->status = $request->status;
        $video_gallery->link = $request->link;

        $image = $request->file('image');
        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/video_gallery/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $video_gallery->image = $image_image_url;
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

    public function update(Request $request, $id)
    {

        $video_gallery = VideosGallery::find($id);

        $video_gallery->title = $request->input('title');
        $video_gallery->slug = Str::slug($request->input('title'));
        $video_gallery->link = $request->input('link');
        $video_gallery->status = $request->input('status');
        $image = $request->file('image');

        if(isset($image)){
            if(file_exists($video_gallery->image)){
                unlink($video_gallery->image);
            }
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/video_gallery/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $video_gallery->image = $image_url;
        }

        $video_gallery->save();
        return redirect()->back()->with('message','Videos updated Successfully');
    }

    public function destroy($id)
    {
        $video_gallery = VideosGallery::find($id);
        $video_gallery->delete();

        return redirect()->back()->with('error','Videos deleted Successfully!');
    }
}
