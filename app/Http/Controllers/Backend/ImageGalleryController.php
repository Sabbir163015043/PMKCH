<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\ImageGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Admin\Website;

class ImageGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $images = ImageGallery::all();
        return view('backend.pages.image-gallery.index', compact('images', 'website'));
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
            'gal_image' => 'required',
        ]);

        $img_gallery = new ImageGallery();
        $img_gallery->title = $request->title;
        $img_gallery->status = $request->status;
        $image = $request->file('gal_image');
        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/image_gallery/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $img_gallery->image = $image_image_url;
                $img_gallery_insert = $img_gallery->save();
                if ($img_gallery_insert) {
                    return redirect()->back()->with('message','Image added Successfully');
                }else{
                    return redirect()->back()->with('error','Image dose not added!');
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
        $data = array();
        $data['title'] = $request->input('title');
        $data['status'] = $request->input('status');
        $image = $request->file('gal_image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/image_gallery/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $data['image'] = $image_image_url;

                $old_img = DB::table('image_galleries')->where('id', $id)->first();
                $old_feature_img_path = $old_img->image;

                if($old_feature_img_path){
                    $old_feature_img_dlt = unlink($old_feature_img_path);
                    if ($old_feature_img_dlt) {
                        $update_user = DB::table('image_galleries')->where('id', $id)->update($data);
                        if ($update_user) {
                            return redirect()->back()->with('message','Image upadated Successfully!');
                        }else{
                            return redirect()->back()->with('error','Image dose not updated!');
                        }
                    }else{
                        return redirect()->back()->with('error','Old image dose not deleted!');
                    }
                }else{
                    return redirect()->back()->with('error','Have img error!');
                }
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }else{
            $update_user = DB::table('image_galleries')->where('id', $id)->update($data);
            if ($update_user) {
                return redirect()->back()->with('message','Image upadated Successfully!');
            }else{
                return redirect()->back()->with('error','Image dose not updated!');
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
        $old_img = DB::table('image_galleries')->where('id', $id)->first();
        $old_img_path = $old_img->image;
        if($old_img_path){
            unlink($old_img_path);
            $delete = DB::table('image_galleries')->where('id', $id)->delete();
            if($delete){
                return redirect()->back()->with('message','Image deleted Successfully!');
            }else{
                return redirect()->back()->with('error','Have some errors!!');
            }
        }else{
            return redirect()->back()->with('error','Have some errors!!');
        }
    }
}
