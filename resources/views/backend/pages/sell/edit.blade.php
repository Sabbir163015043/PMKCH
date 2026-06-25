@extends('backend.layouts.master')

@section('title')
Edit Product Sell - Dashboard
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

<style>
    .btn-text-color{
        color:#000 !important;
    }
</style>
@endsection


@section('back-content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Product Sell Update</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.product_sell') }}">All Product Sell</a></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card card-success">

            <div class="card-header">
                <h3 class="card-title">Product Sell Update</h3>
            </div>

            <div class="card-body">

                @php
                    $product_ids = explode('|', $sells->product_id);
                    $qtys        = explode('|', $sells->qty);
                    $prices      = explode('|', $sells->price);
                    $percentages = explode('|', $sells->percentage ?? '');
                    $discounts   = explode('|', $sells->discount ?? '');
                    $t_prices    = explode('|', $sells->t_price);
                @endphp


                <form action="{{ route('admin.product_sell.update',$sells->id) }}" method="POST">
                    @csrf

                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                    <table class="table table-bordered table-striped">

                        <thead class="bg-info text-white">
                            <tr>
                                <th>Medicine Name</th>
                                <th>QTY</th>
                                <th>Price</th>
                                <th>Percentage (%)</th>
                                <th>Discount Amount</th>
                                <th>Total Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="diagnosis">

                            @foreach($product_ids as $key => $pid)

                            <tr>

                                <td>
                                    <select class="form-control select2 product" name="product_id[]" style="width:100%">
                                        <option value="">Select One</option>
                                        @foreach ($all_products as $product)
                                            <option value="{{ $product->id }}"
                                                {{ $product->id == $pid ? 'selected' : '' }}>
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number" name="qty[]" class="form-control qty"
                                        value="{{ $qtys[$key] ?? 0 }}">
                                </td>

                                <td>
                                    <input type="number" name="price[]" class="form-control price"
                                        value="{{ $prices[$key] ?? 0 }}">
                                </td>

                                <td>
                                    <select name="percentage[]" class="form-control percentage">
                                        <option value="0" {{ ($percentages[$key] ?? 0) == 0 ? 'selected' : '' }}>0%</option>
                                        <option value="5" {{ ($percentages[$key] ?? 0) == 5 ? 'selected' : '' }}>5%</option>
                                        <option value="10" {{ ($percentages[$key] ?? 0) == 10 ? 'selected' : '' }}>10%</option>
                                    </select>
                                </td>

                                <td>
                                    @php
                                        $price = (float) ($prices[$key] ?? 0);
                                        $percentage = (float) ($percentages[$key] ?? 0);
                                        $qty = (int) ($qtys[$key] ?? 0);

                                        $unitDiscount = ($price * $percentage) / 100;
                                        $rowDiscount = $unitDiscount * $qty;
                                    @endphp

                                    <input type="text" name="discount[]" class="form-control discount"
                                        value="{{ number_format($rowDiscount, 2) }}" readonly>
                                </td>

                                <td>
                                    <input type="text" name="t_price[]" class="form-control t_price"
                                        value="{{ $t_prices[$key] ?? 0 }}" readonly>
                                </td>

                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-success DiaAddBtn">+</button>
                                        <button type="button" class="btn btn-sm btn-danger DiaRemoveBtn">-</button>
                                    </div>
                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                        <tfoot>
                            <tr class="bg-light font-weight-bold">

                                <td>Total</td>

                                <td>
                                    <input type="text" id="total_qty" class="form-control" readonly>
                                </td>

                                <td></td>
                                <td></td>

                                <td>
                                    <input type="text" id="total_discount" class="form-control" readonly>
                                </td>

                                <td>
                                    <input type="text" id="grand_total" class="form-control" readonly>
                                </td>

                                <td></td>

                            </tr>
                        </tfoot>

                    </table>


                    {{-- NOTE SECTION (FIXED POSITION) --}}
                    <div class="form-group col-lg-12 col-md-12 col-12">
                        <label for="note">Note</label>
                        <textarea id="mytextarea" class="textarea" rows="10" name="note" value="{{ $sells->note  }}" >
                            {{ $sells->note }}
                        </textarea>
                    </div>


                    {{-- SUBMIT BUTTON --}}
                    <button type="submit" class="btn btn-success">
                        Update
                    </button>

                </form>

            </div>

        </div>
    </div>
</section>

@endsection


@section('js')

<script src="{{ asset('backend/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
$(document).ready(function () {

    $('.select2').select2();

    // ================= ADD ROW =================
    $(document).on('click', '.DiaAddBtn', function () {

        let row = $(this).closest('tr');
        let newRow = row.clone();

        newRow.find('input').val('');
        newRow.find('select').val('0');
        newRow.find('.select2-container').remove();

        $('#diagnosis').append(newRow);
        newRow.find('.select2').select2();

        calculateSummary();
    });

    // ================= REMOVE ROW =================
    $(document).on('click', '.DiaRemoveBtn', function () {
        if ($('#diagnosis tr').length > 1) {
            $(this).closest('tr').remove();
        }
        calculateSummary();
    });

    // ================= CALCULATION =================
    $(document).on('input', '.qty, .price, .percentage', function () {

        let row = $(this).closest('tr');

        let qty = parseFloat(row.find('.qty').val()) || 0;
        let price = parseFloat(row.find('.price').val()) || 0;
        let percent = parseFloat(row.find('.percentage').val()) || 0;

        // unit discount
        let unitDiscount = (price * percent) / 100;

        // row discount (Qty × Unit Discount)
        let rowDiscount = unitDiscount * qty;

        // total price after discount
        let total = (price * qty) - rowDiscount;

        row.find('.discount').val(rowDiscount.toFixed(2));
        row.find('.t_price').val(total.toFixed(2));

        calculateSummary();
    });

    // ================= SUMMARY =================
    function calculateSummary() {

        let qtyTotal = 0;
        let discountTotal = 0;
        let grandTotal = 0;

        $('#diagnosis tr').each(function () {

            let qty = parseFloat($(this).find('.qty').val()) || 0;
            let price = parseFloat($(this).find('.price').val()) || 0;
            let percent = parseFloat($(this).find('.percentage').val()) || 0;

            let unitDiscount = (price * percent) / 100;
            let rowDiscount = unitDiscount * qty;

            qtyTotal += qty;
            discountTotal += rowDiscount;
            grandTotal += (price * qty) - rowDiscount;
        });

        $('#total_qty').val(qtyTotal);
        $('#total_discount').val(discountTotal.toFixed(2));
        $('#grand_total').val(grandTotal.toFixed(2));
    }

    calculateSummary();

});
</script>

@endsection
