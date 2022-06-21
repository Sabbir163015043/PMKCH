@extends('backend.layouts.master')

@section('title')
    Client Expense
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

    <style>
        .pull-right{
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
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">All Client Expense</h3>
                        <a href="{{ route('admin.client-create') }}" class="btn btn-info btn-sm pull-right"><i class="fas fa-plus"></i> Add New</a>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="category" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">#SL</th>
                                    <th width="15%">Name</th>
                                    <th width="10%">Phone</th>
                                    <th width="10%">Date</th>
                                    <th width="40%">Item Info</th>
                                    <th width="10%">Deposit From</th>
                                    <th width="10%">Amount</th>
                                    <th width="10%">Remark</th>
                                    {{-- <th width="5%">Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clientExpenses as $key=>$client)
                                    @php
                                        $cl_info = App\Models\Admin\Client::find($client->client_id);
                                        $cl_dep_info = App\Models\Admin\ClientDeposit::find($client->deposit_id);
                                    @endphp
                                    @if($cl_info)
                                        <tr>
                                            <td>{{$loop->index+1}}</td>
                                            <td>{{ $cl_info->name }}</td>
                                            <td>{{ $cl_info->phone }}</td>
                                            <td>{{ \Carbon\Carbon::parse($client->expense_date)->format('d-m-Y') }}</td>
                                            <td>
                                                @php
                                                    $item = App\Models\Admin\ClientExpenseForItem::where('client_id', $client->client_id)->where('identity_key', $client->identity_key)->first();
                                                @endphp
                                                @if ($item)
                                                    <h6>{{ $item->item }}</h6>
                                                    @php
                                                        $colors = explode(',', $item->color);
                                                        $sizes = explode(',', $item->size);
                                                        $qtys = explode(',', $item->quantity);
                                                        $prices = explode(',', $item->price);
                                                    @endphp
                                                    @foreach ($prices as $item=>$price)
                                                        <p>
                                                            <span>{{ $item+1 }}. </span>
                                                            @if (key_exists($item, $colors))
                                                                <span>Color: {{ $colors[$item] }}</span>,
                                                            @endif
                                                            @if (key_exists($item, $sizes))
                                                                <span>Size: {{ $sizes[$item] }}</span>,
                                                            @endif
                                                            <span>Qty: {{ $qtys[$item] }}</span>,
                                                            <span>Price: {{ $price }}Tk</span>
                                                        </p>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td class="text-success">{{ $cl_dep_info->deposit_no }} ({{ $cl_dep_info->deposit_amount }} Tk)</td>
                                            <td class="text-danger">{{ $client->expense_amount }} Tk</td>
                                            <td>{{ $client->remark }}</td>
                                            {{-- <td>
                                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a>
                                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.client-expense.delete',$client->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>

                                            </td> --}}
                                        </tr>
                                        <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <form action="{{ route('admin.client-expense.update',$client->id) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label for="name">Client</label>
                                                                <select class="form-control select2" style="width: 100%;" name="client_id">
                                                                    <option selected="selected" value="">Select Client</option>
                                                                    @foreach ($clients as $e_client)
                                                                        <option value="{{ $e_client->id }}" @if ($e_client->id == $client->client_id) selected @endif>{{ $e_client->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="expense_amount">Amount</label>
                                                                <input type="number" class="form-control" id="expense_amount" name="expense_amount" required value="{{ $client->expense_amount }}" min="0">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="expense_date">Date</label>
                                                                <input type="date" class="form-control" id="expense_date" name="expense_date" value="{{ \Carbon\Carbon::parse($client->expense_date)->format('Y-m-d') }}">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="nid_no">Remark</label>
                                                                <textarea class="form-control" name="remark" id="remark" cols="30" rows="3">{{ $client->remark }}</textarea>
                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-success">Update</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- ./col -->
            </div>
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

</script>
@endsection
