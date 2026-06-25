<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Backend\Director;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;

class DirectorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $directors = Director::orderBy('id', 'DESC')->get();
        return view('backend.pages.pmkh-profile.director', compact('directors','website'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'designation' => 'required|max:300'
        ]);

        $directors = new Director();

        $directors->name = $request->input('name');
        $directors->slug = Str::slug($request->input('name'));
        $directors->designation = $request->input('designation');
        $directors->link = $request->input('link');
        $directors->details = $request->input('details');
        $directors->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/directors/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $directors->image = $image_url;
        }

        $directors->save();
        return redirect()->back()->with('message','Directors added Successfully');
    }

    public function update(Request $request, $id)
        {
            $request->validate([
                'name' => 'required|max:100',
                'designation' => 'required|max:300'
            ]);

            $directors = Director::find($id);

            $directors->name = $request->input('name');
            $directors->slug = Str::slug($request->input('name'));
            $directors->designation = $request->input('designation');
            $directors->link = $request->input('link');
            $directors->details = $request->input('details');
            $directors->status = $request->input('status');

            $image = $request->file('image');

            if(isset($image)){
                if(file_exists($directors->image)){
                    unlink($directors->image);
                }
                $image_name = Str::random(20);
                $image_ext = strtolower($image->getClientOriginalExtension());
                $image_full_name = $image_name.'.'.$image_ext;
                $image_upload_path = 'backend/img/directors/';
                $image_url = $image_upload_path.$image_full_name;
                $image_success = $image->move($image_upload_path, $image_full_name);
                $directors->image = $image_url;
            }

            $directors->save();
            return redirect()->back()->with('warning','Directors updated Successfully');
        }

    public function destroy($id)
    {
        $directors = Director::find($id);
        $old_feature_img_path = $directors->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $directors->delete();

        return redirect()->back()->with('error','Directors deleted Successfully!');
    }
}
