<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Profile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompantProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $website = Website::latest()->first();
        $profiles = Profile::orderBy('id', 'DESC')->get();
        return view('backend.pages.company-profile.index', compact('profiles', 'website'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.pages.company-profile.postcreate');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $profiles = new Profile();
        $profiles->title = $request->input('title');
        $profiles->menu_name = Str::ucfirst($request->input('menu_name'));
        $profiles->slug = Str::slug($request->input('menu_name'));
        $profiles->details = $request->input('details');
            
        $feature_image = $request->file('image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/profiles/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $profiles->image = $feature_image_image_url;
                $post_insert = $profiles->save();
                if ($post_insert) {
                    return redirect()->back()->with('message','Profile added Successfully');
                }else{
                    return redirect()->back()->with('error','Profile dose not added!');
                }
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }else{
            return redirect()->back()->with('error','Have some different error!');
        }
    }

    public function edit($id)
    {
        
        $website = Website::latest()->first();
        $profiles = DB::table('profiles')->where('id', $id)->first();
      
        return view('backend.pages.company-profile.postupdate', compact('profiles', 'website'));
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
        $profiles = Profile::find($id);
        $profiles->title = $request->input('title');
        $profiles->menu_name = Str::ucfirst($request->input('menu_name'));
        $profiles->slug = Str::slug($request->input('menu_name'));
        $profiles->details = $request->input('details');
            
        $feature_image = $request->file('image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/profiles/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $profiles->image = $feature_image_image_url;
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }

        $post_insert = $profiles->save();
        if ($post_insert) {
            return redirect()->back()->with('message','Profile update Successfully');
        }else{
            return redirect()->back()->with('error','Profile dose not Update!');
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
        
        $profiles = Profile::find($id);
        $old_feature_img_path = $profiles->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $profiles->delete();

        return redirect()->back()->with('message','Profile deleted Successfully!');
    }
}
