<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Management;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       
        $website = Website::latest()->first();
        $teams = Management::orderBy('id', 'DESC')->get();
        return view('backend.pages.team.index', compact('teams', 'website'));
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
        $request->validate([
            'name' => 'required|max:100',
            'designation' => 'required|max:300'
        ]);

        $teams = new Management();

        $icon =trim(implode("|",$request->icon),"|");
        $teams->icon = $icon;
        
        $link =trim(implode("|",$request->link),"|");
        $teams->link = $link;  

        $teams->name = $request->input('name');
        $teams->slug = Str::slug($request->input('name'));
        $teams->designation = $request->input('designation');
        $teams->details = $request->input('details');
        $teams->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/team/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $teams->image = $image_url;
        }

        $teams->save();
        return redirect()->back()->with('message','Team Member added Successfully');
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
       
        $team = Management:: where('id', $id)->first();
      
        return view('backend.pages.team.edit', compact('team'));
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
        $request->validate([
            'name' => 'required|max:100',
            'designation' => 'required|max:300'
        ]);

        $teams = Management::find($id);

        $teams->name = $request->input('name');
        $teams->slug = Str::slug($request->input('name'));
        $teams->designation = $request->input('designation');
        $teams->details = $request->input('details');
        $teams->status = $request->input('status');

        $icon =trim(implode("|",$request->icon),"|");
        $teams->icon = $icon;
        
        $link =trim(implode("|",$request->link),"|");
        $teams->link = $link;  

        $image = $request->file('image');

        if(isset($image)){
            if(file_exists($teams->image)){
                unlink($teams->image);
            }
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/teams/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $teams->image = $image_url;
        }

        $teams->save();
        return redirect('/admin/team')->with('message','Team Member updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $teams = Management::find($id);
        $old_feature_img_path = $teams->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $teams->delete();

        return redirect()->back()->with('warning','Team Member deleted Successfully!');
    }
}
