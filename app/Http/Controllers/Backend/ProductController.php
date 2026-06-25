<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Product;
use App\Models\Admin\Category;
use App\Models\Backend\Dristubutor;
use App\Models\Backend\StockHistory;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $categorys = Category::orderBy('id', 'DESC')->get();
        $dristubutors = Dristubutor::orderBy('id', 'DESC')->get();
        $products = Product::orderBy('id', 'DESC')->get();
        return view('backend.pages.product.index', compact('website', 'categorys','dristubutors','products'));
    }

    public function store(Request $request)
    {

        $products = new Product();
        $products->cat_id = $request->input('cat_id');
        $products->dis_id = $request->input('dis_id');
        $products->name = Str::ucfirst($request->input('name'));
        $products->slug = Str::slug($request->input('name'));
        $products->c_name = $request->input('c_name');
        $products->qty = $request->input('qty');
        $products->p_price = $request->input('p_price');
        $products->s_price = $request->input('s_price');
        $products->validation = $request->input('validation');
        $products->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/Product/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $products->image = $image_url;
        }

        $products->save();
        return redirect()->back()->with('message','Product added Successfully');
    }

    public function update(Request $request, $id)
        {
            // Validation (optional, add as needed)
        $request->validate([
            'name' => 'required|string|max:255',
            'qty'  => 'required|numeric',
            'p_price' => 'required|numeric',
            's_price' => 'required|numeric',
            'cat_id' => 'required',
            'dis_id' => 'required',
        ]);

        $products = Product::findOrFail($id);

        // ✅ Old values (must before assigning new)
        $oldQty = $products->qty;
        $oldPPrice = $products->p_price;
        $oldSPrice = $products->s_price;

        // ✅ New values from request
        $newQty = $request->input('qty');
        $newPPrice = $request->input('p_price');
        $newSPrice = $request->input('s_price');

        // Assign new values
        $products->cat_id = $request->input('cat_id');
        $products->dis_id = $request->input('dis_id');
        $products->name = Str::ucfirst($request->input('name'));
        $products->slug = Str::slug($request->input('name'));
        $products->c_name = $request->input('c_name');
        $products->qty = $newQty;
        $products->p_price = $newPPrice;
        $products->s_price = $newSPrice;
        $products->validation = $request->input('validation');
        $products->status = $request->input('status');
        $products->created_at = $request->input('created_at');
        $products->updated_at = $request->input('updated_at');

        // ✅ Image Upload
        if ($request->hasFile('image')) {
            if ($products->image && file_exists($products->image)) {
                unlink($products->image);
            }
            $image = $request->file('image');
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $image_ext;
            $image_upload_path = 'backend/img/products/';
            $image_url = $image_upload_path . $image_full_name;
            $image->move($image_upload_path, $image_full_name);
            $products->image = $image_url;
        }

        // Save Product
        $products->save();

        // ✅ History Save: Only if qty OR price changed
        if (
            $oldQty != $newQty ||
            $oldPPrice != $newPPrice ||
            $oldSPrice != $newSPrice
        ) {
            // Auto generate reason
            $reason = [];
            if ($oldQty != $newQty) $reason[] = "Qty Changed";
            if ($oldPPrice != $newPPrice) $reason[] = "Buying Price Changed";
            if ($oldSPrice != $newSPrice) $reason[] = "Selling Price Changed";

            StockHistory::create([
                'product_id' => $products->id,

                'old_qty' => $oldQty,
                'new_qty' => $newQty,
                'change'  => $newQty - $oldQty,

                'old_p_price' => $oldPPrice,
                'new_p_price' => $newPPrice,

                'old_s_price' => $oldSPrice,
                'new_s_price' => $newSPrice,

                'reason' => implode(', ', $reason) ?: 'Manual Update',

                // ✅ Set the current edit time
                'created_at' => now(),
                'updated_at' => now(),
                        ]);
        }

        return redirect()->back()->with('success', 'Product updated successfully!');
        }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $products = Product::find($id);
        $products->delete();

        return redirect()->back()->with('error','Product deleted Successfully!');
    }
}
