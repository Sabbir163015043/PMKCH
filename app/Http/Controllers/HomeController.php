<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Services;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use App\Models\Admin\Division;
use App\Models\Admin\ImageGallery;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Post;
use App\Models\Admin\Slider;
use App\Models\Admin\Blog;
use App\Models\Admin\VideoGallery;
use App\Models\Backend\VideosGallery;
use App\Models\Backend\Career;
use App\Models\Backend\Partner;
use App\Models\Backend\Clientimage;
use App\Models\Backend\ClientReview;
use App\Models\Backend\Mission;
use App\Models\Backend\Management;
use App\Models\Backend\Profile;
use App\Models\ProductInfo;
use App\Models\ServiceInfo;
use App\Models\ServicePostCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $website = Website::latest()->first();
        $about = About::latest()->first();
        $product_info = ProductInfo::latest()->first();
        $service_info  = ServiceInfo::latest()->first();
        $mission = Mission::latest()->first();
        $posts = Post::orderBy('id','DESC')->where('status',1)->limit(12)->get();
        $services = Services::orderBy('id','DESC')->get();
        $categorys = Category::where('parent_cat','!=', NULL)->orderBy('id','ASC')->get();
        $service = ServicePostCategory::orderBy('id', 'ASC')->get();
        $feature_image = ImageGallery::where('status', '1')->first();
        $gallery = ImageGallery::where('status', '0')->limit('8')->get();
        $home_posts = Post::orderBy('id','DESC')->limit(8)->get();
        $blogs = Blog::orderBy('id','DESC')->limit(2)->get();
        $slider = Slider::orderBy('id','DESC')->get();
        $client_review = ClientReview::orderBy('id','DESC')->get();
        $client_image = Clientimage::where('status', '1')->orderBy('id','DESC')->get();
        $partners = Partner::where('status', '1')->orderBy('id','DESC')->get();
        $teams = Management::where('status', '1')->orderBy('id','DESC')->get();
        $videos = VideosGallery ::where('status', '1')->orderBy('id','DESC')->get();
        return view('frontend.pages.home', compact('partners','blogs','videos','teams','categorys','website', 'about','service','service_info','feature_image','product_info','services','gallery','mission','home_posts','slider','client_image','client_review'));
    }
    public function about()
    {
        $website = Website::latest()->first();
        $about = About::latest()->first();
        return view('frontend.pages.about-us', compact('website','about'));
    }
    public function service()
    {
        $website = Website::latest()->first();
        $services = Services::orderBy('id','DESC')->get();
        return view('frontend.pages.services', compact('website','services'));
    }
    public function team()
    {
        $website = Website::latest()->first();
        $teams = Management::orderBy('id','DESC')->get();
        return view('frontend.pages.team', compact('website','teams'));
    }
    public function career()
    {
        $website = Website::latest()->first();
        $careers = Career::orderBy('id','DESC')->get();
        return view('frontend.pages.career', compact('website','careers'));
    }
    public function contact()
    {
        $website = Website::latest()->first();
        $careers = Career::orderBy('id','DESC')->get();
        return view('frontend.pages.contact', compact('website','careers'));
    }

    public function category($id)
    {
        
        $website = Website::latest()->first();
        $category_name = Category::find($id);
        $title = $category_name->cat_name;
        $projects = Post::where('cat_id',$id)->orderBy('id','DESC')->where('status',1)->paginate(9);
        return view('frontend.pages.project', compact('website','category_name','projects','title'));
    }
    public function blog_details($slug)
    {
        
        $website = Website::latest()->first();
        $blog = Blog::where('slug', $slug)->first();
        $recent = Blog::where('slug', $slug)->limit(5)->get();
        return view('frontend.pages.blog-details', compact('blog','website','recent'));
    }
    public function profile_details($slug)
    {
        
        $website = Website::latest()->first();
        $profile = Profile::where('slug', $slug)->first();
        return view('frontend.pages.profile-details', compact('website','profile'));
    }
    public function project_details($slug)
    {
        
        $website = Website::latest()->first();
        $project = Post::where('slug', $slug)->first();
        return view('frontend.pages.project-details', compact('website','project'));
    }
}
