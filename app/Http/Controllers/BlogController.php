<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use App\Models\Admin\Division;
use App\Models\Admin\ImageGallery;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Blog;
use App\Models\Admin\Slider;
use App\Models\Admin\Post;
use App\Models\Admin\VideoGallery;
use App\Models\ServicePostCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $website = Website::latest()->first();
        $about = About::latest()->first();
        $home_posts = Blog::orderBy('id','DESC')->paginate(8);
        $slider = Slider::all();
         return view('frontend.pages.blog', compact('website', 'about','home_posts','slider'));
    }

    
    public function show($slug)
    { 
        $about = About::latest()->first();
        $post = Blog::where('slug', $slug)->first();
        return view('frontend.pages.blog-details', compact('post','about'));
    }
}

