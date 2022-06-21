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
use App\Models\ProductInfo;
use App\Models\ServicePostCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class ProductController extends Controller
{
    public function index()
    {
        $category = Category::latest()->get();
        $about = About::latest()->first();
        $posts = Post::orderBy('id','DESC')->where('status',1)->paginate(9);
        return view('frontend.pages.product', compact('posts','category','about'));
    }
    public function categoryproduct($id)
    {
        $about = About::latest()->first();
        $category_name = Category::find($id);
        $posts = Post::where('cat_id',$id)->orderBy('id','DESC')->where('status',1)->paginate(9);
        $category = Category::latest()->get();
        return view('frontend.pages.categoryproduct', compact('posts','category','category_name','about'));
    }
    public function show($slug)
    { 
        $about = About::latest()->first();
        $post = Post::where('slug', $slug)->first();
        $category = Category::find($post->cat_id);
        return view('frontend.pages.post-details', compact('post','about','category'));
    }
}
