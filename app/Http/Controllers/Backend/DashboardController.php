<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Blog;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use App\Models\Admin\ImageGallery;
use App\Models\Admin\Post;
use App\Models\Admin\Slider;
use App\Models\Backend\Clientimage;
use App\Models\Backend\Management;
use App\Models\Backend\VideosGallery;
use App\Models\Backend\Profile;
use App\Models\Feadback;

class DashboardController extends Controller
{
    public function index()
    {
        $website = Website::latest()->first();
        $managements = Management ::count();
        $posts = Post ::count();
        $blog = Blog ::count();
        $videos = VideosGallery ::count();
        $feadback = Feadback ::count();
        $clientimg = Clientimage ::count();
        $sliders = Slider ::count();
        return view('backend.pages.dashboard.index', compact('website','clientimg','managements','posts','blog','videos','feadback','sliders'));
    }
}
