<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\ServicePostCategory;
use App\Models\Admin\Post;
use App\Models\Admin\ImageGallery;
use App\Models\About;

class FactoryController extends Controller
{
    public function show()
    {
        $about = About::latest()->first();
        $factory = Doctor::latest()->first();
        $service = ServicePostCategory::orderBy('id', 'ASC')->get();
        $home_posts = Post::orderBy('id','DESC')->limit(12)->get();
        $feature_image = ImageGallery::where('status', '1')->first();
        $gallery = ImageGallery::where('status', '0')->limit('8')->get();
        return view('frontend.pages.factory', compact('service', 'factory','home_posts','feature_image','gallery','about'));
    }
}
