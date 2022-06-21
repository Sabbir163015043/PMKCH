@extends('backend.layouts.master')

@section('title')
Report Details - Dashboard
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
{{-- select2 --}}
<link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection

@section('back-content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Report Details</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Report Details</li>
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
            <div class="col-lg-4 col-md-4 col-12">
                <!-- small box -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">{{ $r_client->name }}'s Deposite</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="category" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="2%">#SL</th>
                                    <th width="10%">Date</th>
                                    <th width="10%">Amount</th>
                                    <th width="10%">Remark</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clientDeposits as $key=>$client)
                                    <tr>
                                        <td>{{$loop->index+1}}</td>
                                        <td>{{ \Carbon\Carbon::parse($client->deposit_date)->format('d-m-Y') }}</td>
                                        <td>{{ $client->deposit_amount }} Tk</td>
                                        <td>{{ $client->remark }}</td>
                                        <td>
                                            <a href="{{ route('admin.client-expense-report',[$client->id, $r_client->id]) }}" class="btn btn-warning btn-sm"><i class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-12">
                <!-- small box -->
                <div class="card card-danger">
                    <div class="card-header">
                        <h3 class="card-title">{{ $r_client->name }}'s Expense</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="expDetails" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">#SL</th>
                                    <th width="10%">Date</th>
                                    <th width="10%">Amount</th>
                                    <th width="10%">Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clientExpenses as $key=>$client)
                                    <tr>
                                        <td>{{$loop->index+1}}</td>
                                        <td>{{ \Carbon\Carbon::parse($client->expense_date)->format('d-m-Y') }}</td>
                                        <td>{{ $client->expense_amount }} Tk</td>
                                        <td>{{ $client->remark }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- ./col -->
            </div>

            <div class="col-lg-4 col-md-4 col-12">
                <!-- small box -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">{{ $r_client->name }}'s Balance</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="expDetails" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="10%">Total Deposite</th>
                                    <th width="10%">Total Expense</th>
                                    <th width="10%">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $totalDeposit }}Tk</td>
                                    <td>{{ $totalExpense }}Tk</td>
                                    <td>{{ $balance }}Tk</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- ./col -->
            </div>
        </div>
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
        $("#expDetails").DataTable({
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

</script>
@endsection
