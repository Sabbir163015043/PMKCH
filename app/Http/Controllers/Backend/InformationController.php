<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Information;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;
class InformationController extends Controller
{
    public function index()
    {
        $website = Website::latest()->first();
        $informations = Information::orderBy('id', 'DESC')->get();
        return view('backend.pages.extra.info', compact( 'website','informations'));
    }

    public function create()
    {
        $website = Website::latest()->first();
        return view('backend.pages.extra.create', compact( 'website'));
    }

    public function store(Request $request)
    {
       $informations = new Information();

        $informations->title = $request->input('title');
        $informations->slug = Str::slug($request->input('title'));
        $informations->details = $request->input('details');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/Information/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $informations->image = $image_url;
        }

        $informations->save();
        return redirect()->back()->with('message','Information added Successfully');
    }

    public function edit($id)
    {
        
        $informations = Information:: where('id', $id)->first();
      
        return view('backend.pages.extra.update', compact('informations'));
    }

    public function update(Request $request, $id)
    {

            $informations = Information::find($id);

            $informations->title = $request->input('title');
            $informations->slug = Str::slug($request->input('title'));
            $informations->details = $request->input('details');

            $image = $request->file('image');

            if(isset($image)){
                if(file_exists($informations->image)){
                    unlink($informations->image);
                }
                $image_name = Str::random(20);
                $image_ext = strtolower($image->getClientOriginalExtension());
                $image_full_name = $image_name.'.'.$image_ext;
                $image_upload_path = 'backend/img/Information/';
                $image_url = $image_upload_path.$image_full_name;
                $image_success = $image->move($image_upload_path, $image_full_name);
                $informations->image = $image_url;
            }

            $informations->save();
            return redirect('/admin/information')->with('warning','Information updated Successfully');
    }

    public function destroy($id)
    {
        $informations = Information::find($id);
        $old_feature_img_path = $informations->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $informations->delete();

        return redirect()->back()->with('error','Information deleted Successfully!');
    }
}
