<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Backend\Management;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;

class ManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $managements = Management::orderBy('id', 'DESC')->get();
        return view('backend.pages.pmkh-profile.management', compact('managements','website'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'designation' => 'required|max:300'
        ]);

        $managements = new Management();

        $icon =trim(implode("|",$request->icon),"|");
        $managements->icon = $icon;
        
        $link =trim(implode("|",$request->link),"|");
        $managements->link = $link;  

        $managements->name = $request->input('name');
        $managements->slug = Str::slug($request->input('name'));
        $managements->designation = $request->input('designation');
        $managements->details = $request->input('details');
        $managements->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/managements/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $managements->image = $image_url;
        }

        $managements->save();
        return redirect()->back()->with('message','Team Member added Successfully');
    }

    public function edit($id)
    {
        
        $managements = Management:: where('id', $id)->first();
      
        return view('backend.pages.pmkh-profile.edit-management', compact('managements'));
    }

    public function update(Request $request, $id)
        {
            $request->validate([
                'name' => 'required|max:100',
                'designation' => 'required|max:300'
            ]);

            $managements = Management::find($id);

            $managements->name = $request->input('name');
            $managements->slug = Str::slug($request->input('name'));
            $managements->designation = $request->input('designation');
            $managements->details = $request->input('details');
            $managements->status = $request->input('status');

            $icon =trim(implode("|",$request->icon),"|");
            $managements->icon = $icon;
            
            $link =trim(implode("|",$request->link),"|");
            $managements->link = $link;  

            $image = $request->file('image');

            if(isset($image)){
                if(file_exists($managements->image)){
                    unlink($managements->image);
                }
                $image_name = Str::random(20);
                $image_ext = strtolower($image->getClientOriginalExtension());
                $image_full_name = $image_name.'.'.$image_ext;
                $image_upload_path = 'backend/img/managements/';
                $image_url = $image_upload_path.$image_full_name;
                $image_success = $image->move($image_upload_path, $image_full_name);
                $managements->image = $image_url;
            }

            $managements->save();
            return redirect('/admin/management')->with('warning','Team Member updated Successfully');
        }

    public function destroy($id)
    {
          $managements = Management::find($id);
        $old_feature_img_path = $managements->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $managements->delete();

        return redirect()->back()->with('error','Team Member deleted Successfully!');
    }
}
