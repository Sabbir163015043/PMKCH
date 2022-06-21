<?php

namespace App\Http\Controllers;
use App\Models\About;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use App\Models\Admin\Division;
use App\Models\Admin\ImageGallery;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Post;
use App\Models\Admin\Slider;
use App\Models\Admin\VideoGallery;
use App\Models\ServicePostCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function index()
    {
        
        $website = Website::latest()->first();
        $about = About::latest()->first();
        $service = ServicePostCategory::orderBy('id', 'ASC')->get();
        $feature_image = ImageGallery::where('status', '1')->first();
        $gallery = ImageGallery::where('status', '0')->limit('8')->get();
        $home_posts = Post::orderBy('id','DESC')->limit(12)->get();
        $slider = Slider::all();
        return view('frontend.pages.contact', compact('website', 'about','service','feature_image','gallery','home_posts','slider',));
    }
}

