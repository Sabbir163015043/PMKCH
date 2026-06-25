<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Admin\Category;
use App\Models\Admin\Website;
use App\Models\DoctorProfile;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $doctors = DoctorProfile::orderBy('id', 'DESC')->get();
        return view('backend.pages.pmkh-profile.doctor', compact('doctors','website'));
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
        return view('backend.pages.pmkh-profile.create-doctor', compact('categorys', 'website'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request;
       $validatedData = $request->validate([
            
            'title' => 'required|min:3|max:255',
            'details' => 'required',
            'image' => 'required',
        ]);

        $doctors = new DoctorProfile();
        $doctors->cat_id = $request->input('cat_id');
        $doctors->title = Str::ucfirst($request->input('title'));
        $doctors->slug = Str::slug($request->input('title'));
        $doctors->speciality = $request->input('speciality');
        $doctors->degree = $request->input('degree');
        $doctors->details = $request->input('details');

        $feature_image = $request->file('image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/doctor/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            $doctors->image = $feature_image_image_url;
        }
        $doctors->save();
        return redirect()->back()->with('message','Doctor added Successfully');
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
        $categorys = Category::all();
        $doctors = DB::table('doctor_profiles')->where('id', $id)->first();

        return view('backend.pages.pmkh-profile.edit-doctor', compact('doctors','website','categorys'));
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
        $doctors = DoctorProfile::find($id);        
        $doctors->cat_id = $request->input('cat_id');
        $doctors->title = Str::ucfirst($request->input('title'));
        $doctors->slug = Str::slug($request->input('title'));
        $doctors->speciality = $request->input('speciality');
        $doctors->degree = $request->input('degree');
        $doctors->details = $request->input('details');

        $image = $request->file('image');
        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/doctor/';
            $image_image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            if ($image_success) {
                $old_feature_img_path = $doctors->image;
                if(file_exists($old_feature_img_path)){
                    unlink($old_feature_img_path);
                }
                $doctors->image = $image_image_url;
            }
        }

        $doctors->save();
        return redirect('admin/doctor')->with('warning','Doctor Profile updated Successfully....');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $doctors = DoctorProfile::find($id);
        $old_feature_img_path = $doctors->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $doctors->delete();

        return redirect()->back()->with('error','Doctor Profile deleted Successfully!');
    }
}
