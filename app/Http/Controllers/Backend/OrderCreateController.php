<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Product;
use App\Models\Admin\Category;
use App\Models\Backend\Dristubutor;
use App\Models\Backend\OrderManage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class OrderCreateController extends Controller
{

    public function list()
    {
        $website = Website::latest()->first();
        $categorys = Category::orderBy('id', 'DESC')->get();
        $dristubutors = Dristubutor::orderBy('id', 'DESC')->get();
        $products = Product::orderBy('id', 'DESC')->get();
        return view('backend.pages.order.index', compact('website', 'categorys','dristubutors','products'));
    }
    public function index()
    {
        //
    }

   public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::where('id', $request->product_id)
                ->where('status', 1)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                return back()->with('error', 'Product not found!');
            }

            if ($product->qty < $request->qty) {
                return back()->with('error', 'Not enough stock available!');
            }

            // 🔥 snapshot price
            $unitPrice = $product->s_price;
            $totalPrice = $unitPrice * $request->qty;

            OrderManage::create([
                'user_id'     => auth()->id(),
                'product_id'  => $product->id,
                'qty'         => $request->qty,
                'unit_price'  => $unitPrice,
                'total_price' => $totalPrice,
                'note'        => $request->note,
                'status'      => 1,
            ]);

            // stock কমানো
            $product->decrement('qty', $request->qty);

            DB::commit();

            return back()->with('message', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('error', 'Something went wrong!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
