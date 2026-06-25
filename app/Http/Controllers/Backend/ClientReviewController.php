<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Category;
use App\Models\Backend\ClientReview;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClientReviewController extends Controller
{
    public function index()
    {
        $website = Website::latest()->first();
        $categorys = Category::all();
        $client_review = ClientReview::all();
        return view('backend.pages.client.index', compact('categorys', 'website','client_review'));
    }

    public function store(Request $request)
    {

        $client_review = new ClientReview();

        $client_review->title = Str::ucfirst($request->input('title'));
        $client_review->slug = Str::slug($request->input('title'));
        $client_review->address = $request->input('address');
        $client_review->description = $request->input('description');
        $client_review->post_date = date('d-M');
        date_default_timezone_set("Asia/Dhaka");
        $client_review->post_time = date("g:i a");
        $client_review->meta_keyword = $request->input('meta_keyword');
        $client_review->meta_description = $request->input('meta_description');

        $feature_image = $request->file('image');

        if(isset($feature_image)){
            $feature_image_name = Str::random(20);
            $feature_image_ext = strtolower($feature_image->getClientOriginalExtension());
            $feature_image_full_name = $feature_image_name.'.'.$feature_image_ext;
            $feature_image_upload_path = 'backend/img/client_review/';
            $feature_image_image_url = $feature_image_upload_path.$feature_image_full_name;
            $feature_image_success = $feature_image->move($feature_image_upload_path, $feature_image_full_name);
            $client_review->image = $feature_image_image_url;
        }
        $client_review->save();
        return redirect()->back()->with('message','Client Review added Successfully');
    }

    public function edit($id)
    {
        $website = Website::latest()->first();
        $client_review = DB::table('posts')->where('id', $id)->first();

        return view('backend.pages.client.postupdate', compact('client', 'website'));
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
        // $validatedData = $request->validate([

        //     'title' => 'required|min:3|max:255',
        //     'details' => 'required',
        // ]);

        $client_review = ClientReview::find($id);
        // $client_review->title = $request->input('title');
        $client_review->title = Str::ucfirst($request->input('title'));
        $client_review->slug = Str::slug($request->input('title'));
        $client_review->address = $request->input('address');
        $client_review->description = $request->input('description');
        $client_review->meta_keyword = $request->input('meta_keyword');
        $client_review->meta_description = $request->input('meta_description');
        $client_review->post_date = date('d-M-Y');
        date_default_timezone_set("Asia/Dhaka");
        $client_review->post_time = date("g:i a");
        $client_review->user_id = Auth::id();




        $client_review->save();


        return redirect()->route('admin.clientreview')->with('message','Client Review Update Successfully');
    }




    // Change news activity--------------
    public function post_activity(Request $request)
    {
        // return $request->user_id;
        $news = ClientReview::find($request->post_id);
        $news->status = $request->status;
        $news->save();

        // return response()->json(['success'=>'Status change successfully.']);
        return "Status change successfully.";
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = ClientReview::find($id);
        $old_feature_img_path = $post->image;
        if(file_exists($old_feature_img_path)){
            unlink($old_feature_img_path);
        }

        $post->delete();

        return redirect()->back()->with('warning','Review deleted Successfully!');
    }

}
