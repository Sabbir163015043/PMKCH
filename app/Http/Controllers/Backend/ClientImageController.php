<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Category;
use App\Models\Backend\Clientimage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClientImageController extends Controller
{
    public function index()
    {
        $website = Website::latest()->first();
        $categorys = Category::all();
        $clientimg = Clientimage ::all();
        return view('backend.pages.client.index2', compact('categorys', 'website','clientimg'));
    }
    public function store(Request $request)
    {
        // $validatedData = $request->validate([
            
        //     'title' => 'required|min:3|max:255',
        //     'details' => 'required',
        //     'feature_image' => 'required',
        // ]);

        $client_image = new Clientimage();
        
        $client_image->title = Str::ucfirst($request->input('title'));
        $client_image->slug = Str::slug($request->input('title'));
      
        $client_image->status = '1';
            
        $feature_image = $request->file('image');
           
        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/client_image/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $client_image->image = $feature_image_image_url;
                $post_insert = $client_image->save();
                if ($post_insert) {
                    return redirect('/admin/client-review-image')->with('message','Client Image Update Successfully');
                }else{
                    return redirect()->back()->with('error','Client Image dose not added!');
                }
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }else{
            return redirect()->back()->with('error','Have some different error!');
        }
    }


    public function update(Request $request, $id)
    {
        // return $request;
        // $validatedData = $request->validate([
            
        //     'title' => 'required|min:3|max:255',
           
        // ]);

        $client_image = Clientimage::find($id);
        
        $client_image->title = Str::ucfirst($request->input('title'));
        $client_image->slug = Str::slug($request->input('title'));
      
        $client_image->status = '1';
            
        $feature_image = $request->file('image');
           

        if(isset($feature_image)){
            $old_feature_img_path = $client_image->image;
            if(file_exists($old_feature_img_path)){
                unlink($old_feature_img_path);
            }
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/client_image/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            if ($feature_image_success) {
                $client_image->image = $feature_image_image_url;
            }else{
                return redirect()->back()->with('error','Image not store to folder!');
            }
        }

        $clientimg_insert = $client_image->save();
        if ($clientimg_insert) {
            return redirect('/client-review-image')->with('message','clientimg update Successfully');
        }else{
            return redirect()->back()->with('error','clientimg dose not added!');
        }

    }
      public function destroy($id)
    {
        $client_image = Clientimage::find($id);
        $old_feature_img_path = $client_image->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $client_image->delete();

        return redirect()->back()->with('warning','Partner deleted Successfully!');
    }
}