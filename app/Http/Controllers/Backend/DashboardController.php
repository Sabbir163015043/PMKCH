<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Admin\Category;
use App\Models\Admin\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Backend\Prescription;
use App\Models\Backend\PatientProfile;
use App\Models\Backend\OrderManage;
use App\Models\Backend\Product;
use App\Models\Backend\Dristubutor;
use App\Models\Backend\Ads;
use App\Models\Backend\Product_sell;
use App\Models\Backend\Works;
use App\Models\Backend\Support_Center;
use App\Models\Backend\Zone_Branch;
use App\Models\Backend\LeaveApllication;
use App\Models\Backend\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        $website = Website::latest()->first();
        $roles = Role ::count();
        $users = User ::count();
        $category = Category ::count();
        $prescription = $presciptions = Prescription::with(['patient','product'])
                        ->where('user_id', Auth::id())
                        ->count();
        $members = PatientProfile::count();
        $orders = OrderManage::where('user_id', auth()->id())->count();
        $products = Product::orderBy('id', 'DESC')->count();
        $dristubutors = Dristubutor::count();
        $lists = OrderManage::count();
        $notices = Ads::count();
        $all_presciption = Prescription::count();
        $all_product_sell = Product_sell::count();
        $areas = Zone_Branch::count();
        $all_work_list = Works::count();
        $my_isuue = Support_Center::where('user_cre', auth()->id())->where('action', 'Pending')->count();
        $assigned_isuue = Support_Center::where('user_id', auth()->id())->where('action', 'Pending')->count();
        $all_isuue = Support_Center::where('action', 'Pending')->count();
        $leaves = LeaveApllication::with('user.branch')->where('user_id', Auth::id())->orderBy('id', 'DESC')->count();
        $attendances = Attendance::where('user_id', auth()->id())->latest()->count();

        return view('backend.pages.dashboard.index', compact('website','roles','users','category','prescription','members','orders','products','dristubutors','lists','notices',
        'all_product_sell','all_work_list','my_isuue','assigned_isuue','all_isuue','all_presciption','areas','leaves','attendances'));
    }
}
