<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Partner;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Website;
use Illuminate\Support\Str;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $partners = Partner ::all();
        return view('backend.pages.partner.index', compact('partners', 'website'));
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
            'image' => 'required',
        ]);

        $partners = new Partner();
        $partners->status = '1';
            
        $feature_image = $request->file('image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/partners/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $partners->image = $feature_image_image_url;
                $post_insert = $partners->save();
                if ($post_insert) {
                    return redirect()->back()->with('message','Partner added Successfully');
                }else{
                    return redirect()->back()->with('error','Partner dose not added!');
                }
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }else{
            return redirect()->back()->with('error','Have some different error!');
        }
    }
    
    public function destroy($id)
    {
        $partners = Partner::find($id);
        $old_feature_img_path = $partners->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $partners->delete();

        return redirect()->back()->with('message','Partner deleted Successfully!');
    }
}
