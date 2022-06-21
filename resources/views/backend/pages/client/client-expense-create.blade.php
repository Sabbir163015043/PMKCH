@extends('backend.layouts.master')

@section('title')
Client Expense - Dashboard
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
{{-- select2 --}}
<link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

<style>
    .pull-right {
        float: right;
    }

</style>
@endsection

@section('back-content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Client Expense</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">All Client Expense</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- small box -->
                <form action="{{ route('admin.client-expense.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">New Expense</h3>
                        </div>
                        <div class="card-body row">

                            <div class="form-group col-lg-6 col-md-6 col-12">
                                <label for="name">Client <span class="text-danger">*</span></label>
                                <select class="form-control select2" style="width: 100%;" required id="client_id" name="client_id">
                                    <option selected="selected" value="">Select Client</option>
                                    @foreach ($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-groupcol-lg-6 col-md-6 col-12">
                                <label for="name">Deposit List <span class="text-danger">*</span></label>
                                <select class="form-control select2" style="width: 100%;" required id="deposit_id" name="deposit_id">
                                    <option selected="selected" value="">Select Deposit</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-12 col-md-12 col-12">
                                <label for="item">Item Name</label>
                                <button type="button" class="btn btn-sm btn-success pull-right" id="add_item_area" data-id="1"><i class="fas fa-plus"></i></button>
                                <input type="text" class="form-control" id="item" name="item" placeholder="Item name">
                            </div>

                            <div class="form-group col-lg-12 col-md-12 col-12">
                                <table class="table table-bordered table-hover" id="item_info_area">
                                    <thead>
                                        <tr>
                                            <th>Color</th>
                                            <th>Size</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="remove_tr_1">
                                            <td><input type="text" class="form-control" id="item_color_1" name="item_color[]" placeholder="Item color"></td>
                                            <td><input type="text" class="form-control" id="item_size_1" name="item_size[]" placeholder="Item size"></td>
                                            <td><input type="text" class="form-control" id="item_qty_1" name="item_qty[]" onkeyup="productQtyChange('1')" value="0" min="0"></td>
                                            <td>
                                                <input type="number" class="form-control" id="item_price_1" name="item_price[]" onkeyup="productPriceChange('1')" value="0" min="0">
                                                <input type="hidden" class="form-control" id="total_item_price_1" value="0" min="0">
                                            </td>
                                            <td><button type="button" class="btn btn-sm btn-danger" id="1" onclick="removeItemFromTable(this)"><i class="fas fa-minus"></i></button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="form-group form-group col-lg-6 col-md-6 col-12">
                                <label for="expense_amount">Amount</label>
                                <input type="number" class="form-control" readonly id="expense_amount" name="expense_amount" required value="0" min="0">
                            </div>

                            <div class="form-group form-group col-lg-6 col-md-6 col-12">
                                <label for="expense_date">Date</label>
                                <input type="date" class="form-control" id="expense_date" name="expense_date" value="{{ date('Y-m-d') }}">
                            </div>

                            <div class="form-group form-group col-12">
                                <label for="nid_no">Remark</label>
                                <textarea class="form-control" name="remark" id="remark" cols="30" rows="3"></textarea>
                            </div>

                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- ./col -->
            <!-- /.row -->
        </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
@endsection

@section('js')
<script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<!-- Select2 -->
<script src="{{ asset('backend/plugins/select2/js/select2.full.min.js') }}"></script>

<script>
    $(function() {
        $("#category").DataTable({
            "responsive": true
            , "autoWidth": false
        , });
        $('#example2').DataTable({
            "paging": true
            , "lengthChange": false
            , "searching": false
            , "ordering": true
            , "info": true
            , "autoWidth": false
            , "responsive": true
        , });
    });

    $(function() {
        $('.select2').select2();
    });

    $(document).ready(function() {
        $('#client_id').on('change', function(e) {
            var client_id = e.target.value;
            console.log(client_id);
            $.ajax({
                url: "{{ route('admin.get-client-deposit') }}"
                , type: "POST"
                , data: {
                    client_id: client_id
                    , _token: '{{ csrf_token() }}'
                , }
                , success: function(data) {
                    $('#deposit_id').html(data.html);
                }
            })
        });
    });

    $('#add_item_area').on('click', function() {
        var id = $(this).data().id;
        var s = parseInt(id) + 1;
        $('#add_item_area').data('id', s);
        $.ajax({
            type: "POST"
            , url: "{{ route('admin.add_item_info') }}"
            , data: {
                id: id
                , _token: '{{csrf_token()}}'
            }
            , success: function(data) {
                console.log(data);
                $('#item_info_area tbody:last-child').append(data);
            }
        });
    });


    function removeItemFromTable(obj) {
        var id = obj.id;

        var total_item_price = parseInt($('#total_item_price_'+id).val());
        var expense_amount = parseInt($('#expense_amount').val());
        $('#expense_amount').val(parseInt(expense_amount) - parseInt(total_item_price));

        $('#remove_tr_' + id).remove();
    }

    function productQtyChange(id) {
        var item_qty = $('#item_qty_'+id).val();
        if(item_qty == '' || !$.isNumeric(item_qty)){
            item_qty = parseInt('0');
        }
        var item_price = parseInt($('#item_price_'+id).val());
        var st_price = parseInt(item_price) * parseInt(item_qty);

        var total_item_price = parseInt($('#total_item_price_'+id).val());
        var expense_amount = parseInt($('#expense_amount').val());
        $('#expense_amount').val(parseInt(expense_amount) - parseInt(total_item_price));

        var total_item_price = $('#total_item_price_'+id).val(parseInt(st_price));
        var total_item_price = parseInt($('#total_item_price_'+id).val());
        var expense_amount = parseInt($('#expense_amount').val());
        $('#expense_amount').val(parseInt(total_item_price) + parseInt(expense_amount));
    }

    function productPriceChange(id) {
        var item_price = $('#item_price_'+id).val();
        if(item_price == '' || !$.isNumeric(item_price)){
            item_price = parseInt('0');
        }
        var item_qty = parseInt($('#item_qty_'+id).val());
        var st_price = parseInt(item_price) * parseInt(item_qty);

        var total_item_price = parseInt($('#total_item_price_'+id).val());
        var expense_amount = parseInt($('#expense_amount').val());
        $('#expense_amount').val(parseInt(expense_amount) - parseInt(total_item_price));

        var total_item_price = $('#total_item_price_'+id).val(parseInt(st_price));
        var total_item_price = parseInt($('#total_item_price_'+id).val());
        var expense_amount = parseInt($('#expense_amount').val());
        $('#expense_amount').val(parseInt(total_item_price) + parseInt(expense_amount));
    }

</script>
@endsection
