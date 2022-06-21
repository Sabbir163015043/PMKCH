<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\ServicePostCategory;
use App\Models\Admin\Post;
use App\Models\Admin\ImageGallery;
class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        $about = About::latest()->first();
        $service = ServicePostCategory::orderBy('id', 'ASC')->get();
        $home_posts = Post::orderBy('id','DESC')->limit(12)->get();
        $feature_image = ImageGallery::where('status', '1')->first();
        $gallery = ImageGallery::where('status', '0')->limit('8')->get();
        return view('frontend.pages.about-us', compact('service', 'about','home_posts','feature_image','gallery'));
    }

    public function service_details($slug)
    {
        $about = About::latest()->first();
        $service = ServicePostCategory::orderBy('id', 'ASC')->get();
        $service_details = ServicePostCategory::where('slug', $slug)->first();
        return view('frontend.pages.service-details', compact('service','service_details','about'));
    }

    /**
     * Show the form for editing the specified resource.
     *return view('frontend.pages.about');
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
