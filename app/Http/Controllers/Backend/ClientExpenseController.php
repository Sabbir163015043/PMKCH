<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Client;
use App\Models\Admin\ClientDeposit;
use App\Models\Admin\ClientExpense;
use App\Models\Admin\ClientExpenseForItem;
use App\Models\Admin\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $clients = Client::latest()->get();
        $clientExpenses = ClientExpense::latest()->get();
        return view('backend.pages.client.client-expense', compact('website','clients','clientExpenses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $website = Website::latest()->first();
        $clients = Client::latest()->get();
        return view('backend.pages.client.client-expense-create', compact('website','clients'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'client_id' => 'required|max:100',
            'expense_amount' => 'required|max:100',
        ],[
            'client_id.required'=> 'Please give a client.',
            'expense_amount.required'=> 'Please give a amount.',
        ]);

        $identity_key = 'EXP-'.random_int(100000, 999999);

        $client_expense = new ClientExpense();

        $client_expense->client_id = $request->input('client_id');
        $client_expense->deposit_id = $request->input('deposit_id');
        $client_expense->expense_amount = $request->input('expense_amount');
        $client_expense->expense_date = $request->input('expense_date');
        $client_expense->identity_key = $identity_key;
        $client_expense->remark = $request->input('remark');

        $client_expense_for_item = new ClientExpenseForItem();

        if ($request->item_color) {
            $item_color = trim(implode(',', $request->item_color), ',');
        } else {
            $item_color = null;
        }

        if ($request->item_size) {
            $item_size = trim(implode(',', $request->item_size), ',');
        } else {
            $item_size = null;
        }

        if ($request->item_qty) {
            $item_qty = trim(implode(',', $request->item_qty), ',');
        } else {
            $item_qty = null;
        }

        if ($request->item_price) {
            $item_price = trim(implode(',', $request->item_price), ',');
        } else {
            $item_price = null;
        }

        $client_expense_for_item->client_id = $request->input('client_id');
        $client_expense_for_item->item = $request->input('item');
        $client_expense_for_item->color = $item_color;
        $client_expense_for_item->size = $item_size;
        $client_expense_for_item->quantity = $item_qty;
        $client_expense_for_item->price = $item_price;
        $client_expense_for_item->expense_date = $request->input('expense_date');
        $client_expense_for_item->identity_key = $identity_key;
        $client_expense_for_item->save();

        $client_expense->save();
        return redirect()->back()->with('message','Expense Added Successfully');
    }

    public function add_item_info(Request $request)
    {
        $id =  $request->id + 1;
        $result = null;

        $result .= '<tr class="purchase-product-table" id="remove_tr_'.$id.'">';
                $result .=   '<td> <input type="text" class="form-control" id="item_color_'.$id.'" name="item_color[]" placeholder="Item color"></td>';
                $result .=   '<td><input type="text" class="form-control" id="item_size_'.$id.'" name="item_size[]" placeholder="Item size"></td>';
                $result .=   '<td><input type="text" class="form-control" id="item_qty_'.$id.'" name="item_qty[]" onkeyup="productQtyChange('.$id.')" value="0" min="0"></td>';
                $result .=   '<td>
                                    <input type="number" class="form-control" id="item_price_'.$id.'" name="item_price[]" onkeyup="productPriceChange('.$id.')" value="0" min="0">
                                    <input type="hidden" class="form-control" id="total_item_price_'.$id.'" value="0" min="0">
                                </td>';
                $result .=   '<td>
                                <button type="button" onclick="removeItemFromTable(this)" id="'.$id.'" class="btn btn-sm btn-danger">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </td>';

            $result .= '</tr>';
        return $result;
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
        $request->validate([
            'client_id' => 'required|max:100',
            'expense_amount' => 'required|max:100',
        ],[
            'client_id.required'=> 'Please give a client.',
            'expense_amount.required'=> 'Please give a amount.',
        ]);

        $client_expense = ClientExpense::find($id);

        $client_expense->client_id = $request->input('client_id');
        $client_expense->expense_amount = $request->input('expense_amount');
        $client_expense->expense_date = $request->input('expense_date');
        $client_expense->remark = $request->input('remark');

        $client_expense->save();
        return redirect()->back()->with('message','Expense Updated Successfully');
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
