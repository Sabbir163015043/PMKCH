<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\OrderManage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Backend\Product;
use App\Models\Backend\Zone_Branch;
use App\Models\User;

class OrderManageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       $website = Website::latest()->first();

        $query = OrderManage::with(['user.branch', 'product']);

        // 🔥 Date filter (fix: include full end date)
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

         // Zone filter
        if ($request->filled('zone_id')) {

            $zoneBranches = Zone_Branch::where('parent_zone', $request->zone_id)
                                        ->pluck('id');

            $query->whereHas('user', function ($q) use ($zoneBranches) {
                $q->whereIn('branch_id', $zoneBranches);
            });
        }

        // Branch filter (optional override)
        if ($request->filled('branch_id')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        // 🔥 Status filter (missing before)
        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();

        // Zones for dropdown
        $zones = Zone_Branch::whereNull('parent_zone')
                        ->where('status', 1)
                        ->get();

        return view('backend.pages.order.manage', compact('orders', 'website','zones'));
    }

    public function getBranches(Request $request)
    {
        return response()->json(
        Zone_Branch::where('parent_zone', $request->zone_id)
            ->where('status', 1)
            ->select('id', 'branch_name', 'branch_code')
            ->get()
    );
    }

    public function update(Request $request, $id)
    {
       $order = OrderManage::findOrFail($id);

        DB::transaction(function () use ($request, $order) {

            $product = Product::where('id', $order->product_id)
                ->lockForUpdate()
                ->first();

            $oldQty = $order->qty;
            $newQty = $request->qty;

            $oldStatus = $order->status;
            $newStatus = $request->status;

            // =========================
            // ✅ ONLY CANCEL হলে stock ফেরত
            // =========================
            if ($oldStatus != 4 && $newStatus == 4) {
                $product->increment('qty', $oldQty);
            }

            // =========================
            // ✅ QTY CHANGE (if not cancelled)
            // =========================
            if ($newStatus != 4) {

                $difference = $newQty - $oldQty;

                if ($difference > 0) {
                    if ($product->qty < $difference) {
                        abort(400, 'Not enough stock!');
                    }
                    $product->decrement('qty', $difference);
                }

                if ($difference < 0) {
                    $product->increment('qty', abs($difference));
                }
            }

            // =========================
            // ✅ PRICE UPDATE (IMPORTANT)
            // =========================
            $unitPrice = $product->s_price;
            $totalPrice = $unitPrice * $newQty;

            // =========================
            // UPDATE ORDER
            // =========================
            $order->update([
                'qty' => $newQty,
                'total_price' => $totalPrice,
                'status' => $newStatus,
                'note' => $request->note,
            ]);
        });

        return redirect()->back()->with('warning','Order updated Successfully...');
    }

    public function view($id)
    {

        $website = Website::latest()->first();
        $order = OrderManage::with(['user.branch','product'])->findOrFail($id);
        return view('backend.pages.order.view', compact('order', 'website'));
    }

    public function destroy($id)
    {
         $order = OrderManage::findOrFail($id);

        DB::transaction(function () use ($order) {

        $product = Product::where('id', $order->product_id)
            ->lockForUpdate()
            ->first();

        if ($product) {
            // Stock Back
            $product->increment('qty', $order->qty);
        }

        // Delete Order
        $order->delete();
    });

    return redirect()->back()->with('message', 'Order deleted and stock updated successfully.');
    }
}
