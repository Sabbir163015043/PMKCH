<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Dristubutor;
use App\Models\Admin\Website;
use Illuminate\Support\Str;

class DristubutorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dristubutors = Dristubutor::orderBy('id', 'DESC')->get();
        $website = Website::latest()->first();
        return view('backend.pages.dristubutor.index', compact('dristubutors', 'website'));
    }

    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'name' => 'required|max:200'
        ]);

        $dristubutors = new Dristubutor();

        $dristubutors->name = $request->input('name');
        $dristubutors->slug = Str::slug($request->input('name'));
        $dristubutors->phone = $request->input('phone');
        $dristubutors->email = $request->input('email');
        $dristubutors->details = $request->input('details');
        $dristubutors->status = $request->input('status');

        $image = $request->file('image');

         if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/dristubutors/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $dristubutors->image = $image_url;
        }

        $dristubutors->save();
        return redirect()->back()->with('message','Dristubutor added Successfully');
    }

    public function update(Request $request, $id)
    {
            $dristubutors = Dristubutor::find($id);
            $dristubutors->name = $request->input('name');
            $dristubutors->slug = Str::slug($request->input('name'));
            $dristubutors->phone = $request->input('phone');
            $dristubutors->email = $request->input('email');
            $dristubutors->details = $request->input('details');
            $dristubutors->status = $request->input('status');

            $image = $request->file('image');

            if(isset($image)){
                if(file_exists($dristubutors->image)){
                    unlink($dristubutors->image);
                }
                $image_name = Str::random(20);
                $image_ext = strtolower($image->getClientOriginalExtension());
                $image_full_name = $image_name.'.'.$image_ext;
                $image_upload_path = 'backend/img/dristubutors/';
                $image_url = $image_upload_path.$image_full_name;
                $image_success = $image->move($image_upload_path, $image_full_name);
                $dristubutors->image = $image_url;
            }

            $dristubutors->save();
            return redirect()->back()->with('warning','Dristubutor updated Successfully');
    }

    public function destroy($id)
    {
        $dristubutors = Dristubutor::find($id);
        $dristubutors->delete();

        return redirect()->back()->with('error','Dristubutor deleted Successfully!');
    }
}
