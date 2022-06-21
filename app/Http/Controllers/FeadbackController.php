<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feadback;
use App\Models\Admin\Website;
use App\Models\Feadback as ModelsFeadback;

class FeadbackController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|min:5|max:100',
            'email' => 'required',
            'phone' => 'required|min:11|max:14',
            'message' => 'required|min:4|max:5000',
        ]);

    $feadback = new Feadback();

    $feadback->name = $request->input('name');
    $feadback->email = $request->input('email');
    $feadback->phone = $request->input('phone');
    $feadback->address = $request->input('address');
    $feadback->department = $request->input('department');
    $feadback->company = $request->input('company');
    $feadback->message = $request->input('message');

    $feadback->save();

    return redirect()->back()->with('message','Your Massage Send Sussesfully . We Will Contact as soon as possible');

    }

    public function show()
    {
        $website = Website::latest()->first();
        $feadback = Feadback::latest()->get();
        return view('backend.pages.feadback.feadback',compact('website','feadback'));
    }
    public function destroy($id)
    {
        $feadback = Feadback::find($id);
        $old_feature_img_path = $feadback->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $feadback->delete();

        return redirect()->back()->with('message','Feedback deleted Successfully!');
    }
}
