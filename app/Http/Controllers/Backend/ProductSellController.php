<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Product_sell;
use App\Models\Backend\Product;
use App\Models\Backend\Zone_Branch;
use Illuminate\Support\Facades\Auth;

class ProductSellController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $website = Website::latest()->first();
        $sells = Product_sell::with(['user.branch'])
                ->where('user_id', Auth::id())
                ->orderBy('id', 'DESC')
                ->get();
        $all_products = Product::orderBy('id', 'DESC')->get();
        return view('backend.pages.sell.index', compact('sells', 'website','all_products'));
    }
    public function store(Request $request)
    {
                $request->validate([
            'user_id'    => 'required',
            'product_id' => 'required|array',
            'qty'        => 'required|array',
            'price'      => 'required|array',
        ]);

        $sells = new Product_sell();

        /*
        |--------------------------------------------------------------------------
        | Basic Fields
        |--------------------------------------------------------------------------
        */
        $sells->product_id = implode('|', $request->product_id);
        $sells->qty        = implode('|', $request->qty);
        $sells->price      = implode('|', $request->price);

        /*
        |--------------------------------------------------------------------------
        | Calculation Fields
        |--------------------------------------------------------------------------
        */
        $percentages = $request->percentage ?? [];
        $discounts   = [];
        $lineTotals  = [];
        $grandTotal  = 0;
        $totalDiscount = 0;

        foreach ($request->qty as $i => $qty) {

            $q = (float) $qty;
            $p = (float) ($request->price[$i] ?? 0);
            $percentage = (float) ($percentages[$i] ?? 0);

            // Discount Amount (single product price অনুযায়ী)
            $discountAmount = ($p * $percentage) / 100;

            // Discounted Price
            $discountedPrice = $p - $discountAmount;

            // Final Total = Discounted Price × Quantity
            $finalTotal = $discountedPrice * $q;

            // Store values
            $discounts[]  = $discountAmount;
            $lineTotals[] = $finalTotal;

            // Grand Total
            $grandTotal += $finalTotal;
        }

        /*
        |--------------------------------------------------------------------------
        | Save Calculated Data
        |--------------------------------------------------------------------------
        */
        $sells->percentage  = implode('|', $percentages);
        $sells->discount    = implode('|', $discounts);
        $sells->t_price     = implode('|', $lineTotals);
        $sells->total_price = $grandTotal;

        /*
        |--------------------------------------------------------------------------
        | Other Fields
        |--------------------------------------------------------------------------
        */
        $sells->user_id = $request->user_id;
        $sells->note    = $request->note;
        $sells->total_discount = array_sum($discounts);

        /*
        |--------------------------------------------------------------------------
        | Save
        |--------------------------------------------------------------------------
        */
        $sells->save();

        return redirect()->back()
            ->with('message', 'Product Sell Information Saved Successfully');
}


    public function edit($id)
    {
        $website = Website::latest()->first();
        $sells = Product_sell::findOrFail($id);
        $all_products = Product::orderBy('id', 'DESC')->get();

        return view('backend.pages.sell.edit', compact('sells', 'website','all_products'));

    }

    public function update(Request $request, $id)
{
    $request->validate([
        'product_id' => 'required|array',
        'qty'        => 'required|array',
        'price'      => 'required|array',
        'percentage' => 'nullable|array',
    ]);

    $sells = Product_sell::findOrFail($id);

    /* -----------------------
    BASIC DATA
    ------------------------*/
    $sells->product_id = implode("|", $request->product_id);
    $sells->qty        = implode("|", $request->qty);
    $sells->price      = implode("|", $request->price);
    $sells->percentage = implode("|", $request->percentage ?? []);

    /* -----------------------
    CALCULATION
    ------------------------*/
    $lineTotals   = [];
    $discountList  = [];
    $grandTotal    = 0;
    $totalDiscount = 0;

    foreach ($request->qty as $i => $qty) {

        $q = (float) $qty;
        $p = (float) ($request->price[$i] ?? 0);
        $per = (float) ($request->percentage[$i] ?? 0);

        // unit discount
        $unitDiscount = ($p * $per) / 100;

        // row discount = qty * unit discount
        $rowDiscount = $unitDiscount * $q;

        // line total
        $total = ($p * $q) - $rowDiscount;

        $lineTotals[]  = $total;
        $discountList[] = $rowDiscount;

        $grandTotal    += $total;
        $totalDiscount += $rowDiscount;
    }

    /* -----------------------
    STORE DATA
    ------------------------*/
    $sells->discount     = implode("|", $discountList);
    $sells->t_price      = implode("|", $lineTotals);
    $sells->total_price  = $grandTotal;
    $sells->total_discount = $totalDiscount;

    $sells->note = $request->note;

    $sells->save();

    return redirect()->route('admin.product_sell')
        ->with('message', 'Product Sell Updated Successfully');
}
    public function view(Request $request)
    {
        $website = Website::latest()->first();

        // Query Start
        $query = Product_sell::with(['user.branch']);

        // From Date Filter
        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        // To Date Filter
        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Zone Filter
        if ($request->zone_id) {

            $query->whereHas('user.branch', function ($q) use ($request) {

                $q->where('parent_zone', $request->zone_id);

            });
        }

        // Branch Filter
        if ($request->branch_id) {

            $query->whereHas('user.branch', function ($q) use ($request) {

                $q->where('id', $request->branch_id);

            });
        }

        // Final Data
        $sells = $query->orderBy('id', 'DESC')->get();

        // Zones
        $zones = Zone_Branch::whereNull('parent_zone')
                    ->where('status', 1)
                    ->get();

        // Branches
        $branches = Zone_Branch::whereNotNull('parent_zone')
                        ->where('status', 1)
                        ->get();

        return view('backend.pages.sell.all',compact('sells', 'website', 'zones', 'branches'));
    }

    public function destroy($id)
    {
        $sells = Product_sell::find($id);
        $sells->delete();

        return redirect()->back()->with('error','Sell Product Data Remove Successfully!');
    }
}
