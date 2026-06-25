<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Ads;
use Illuminate\Support\Str;

class NoticeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $notices = Ads::orderBy('id', 'DESC')->get();
        return view('backend.pages.website.notice',compact('website','notices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:200'
        ]);

        $notices = new Ads();

        $notices->title = $request->input('title');
        $notices->slug = Str::slug($request->input('title'));
        $notices->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/notices/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $notices->image = $image_url;
        }

        $notices->save();
        return redirect()->back()->with('message','Notice added Successfully');
    }

    public function update(Request $request, $id)
    {
        $notices = Ads::find($id);
        $notices->title = $request->input('title');
        $notices->slug = Str::slug($request->input('title'));
        $notices->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            if(file_exists($notices->image)){
                unlink($notices->image);
            }
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/notices/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $notices->image = $image_url;
        }

        $notices->save();
        return redirect()->back()->with('warning','Notice updated Successfully');
    }

    public function destroy($id)
    {
        $notices = Ads::find($id);
        $notices->delete();

        return redirect()->back()->with('error','Notice deleted Successfully!');
    }
}
