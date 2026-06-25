<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Product;
use App\Models\User;
use App\Models\Admin\Website;
use App\Models\Backend\OrderManage;
use App\Models\Backend\Prescription;
use App\Models\Backend\PatientProfile;
use App\Models\Backend\Zone_Branch;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{

    public function index(Request $request)
        {
            $query = Product::query();

            // Date Range Filter
            if ($request->from && $request->to) {
                $query->whereBetween('created_at', [
                    $request->from . ' 00:00:00',
                    $request->to . ' 23:59:59'
                ]);
            }

            $products = $query->latest()->get();

            $totalStock = $products->sum('qty');
            $totalBuying = $products->sum(function($p){
                return $p->p_price * $p->qty;
            });
            $totalSelling = $products->sum(function($p){
                return $p->s_price * $p->qty;
            });
            $totalProfit = $totalSelling - $totalBuying;

            return view('backend.pages.report.product', compact(
                'products',
                'totalStock',
                'totalBuying',
                'totalSelling',
                'totalProfit'
            ));
        }
    public function Order(Request $request)
        {
        $query = OrderManage::with(['user.branch', 'product']);

        // ======================
        // DATE FILTER
        // ======================
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        // ======================
        // ZONE FILTER
        // ======================
        if ($request->filled('zone_id')) {

            $zoneBranches = Zone_Branch::where('parent_zone', $request->zone_id)
                                        ->pluck('id');

            $query->whereHas('user', function ($q) use ($zoneBranches) {
                $q->whereIn('branch_id', $zoneBranches);
            });
        }

        // ======================
        // BRANCH FILTER
        // ======================
        if ($request->filled('branch_id')) {

            $query->whereHas('user', function ($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        // ======================
        // STATUS FILTER
        // ======================
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ======================
        // FINAL DATA
        // ======================
        $orders = $query->latest()->get();

        // ======================
        // DROPDOWN DATA
        // ======================
        $zones = Zone_Branch::whereNull('parent_zone')
                            ->where('status', 1)
                            ->get();

        $branches = Zone_Branch::whereNotNull('parent_zone')
                            ->where('status', 1)
                            ->get();

        $website = Website::latest()->first();

        return view('backend.pages.report.order', compact(
            'orders',
            'zones',
            'branches',
            'website'
        ));
    }

    public function getBranches($zone_id)
    {
        $branches = Zone_Branch::where('parent_zone', $zone_id)
            ->where('status', 1)
            ->select('id', 'branch_name') // গুরুত্বপূর্ণ
            ->get();

        return response()->json($branches);
    }

    public function Presciption(Request $request)
        {
            $website = Website::latest()->first();

            // BASE QUERY
            $query = Prescription::with([
                'patient:id,name,phone,age,card_number',
                'user:id,name,branch_id'
            ]);

            // DATE FILTER
            if ($request->filled('from_date')) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }

            if ($request->filled('to_date')) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }

            // BRANCH FILTER (priority)
            if ($request->filled('branch_id')) {

                $query->whereHas('user', function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });

            }

            // ZONE FILTER
            elseif ($request->filled('zone_id')) {

                $zoneBranches = Zone_Branch::where('parent_zone', $request->zone_id)
                    ->pluck('id');

                $query->whereHas('user', function ($q) use ($zoneBranches) {
                    $q->whereIn('branch_id', $zoneBranches);
                });
            }

            // DATA
            $presciptions = $query->latest()->get();

            // DROPDOWN DATA
            $zones = Zone_Branch::whereNull('parent_zone')
                ->where('status', 1)
                ->select('id','branch_name')
                ->get();

            $branches = Zone_Branch::whereNotNull('parent_zone')
                ->where('status', 1)
                ->select('id','branch_name')
                ->get();
        $products = Product::where('status', 1)
            ->orderByDesc('id')
            ->get();
            return view('backend.pages.report.presciption_report', compact(
                'presciptions',
                'website',
                'zones',
                'branches',
                'products'
            ));
        }
    public function pgetBranches($zone_id)
        {
            $branches = Zone_Branch::where('parent_zone', $zone_id)
                ->where('status', 1)
                ->select('id','branch_name')
                ->get();

            return response()->json($branches);
        }

}
