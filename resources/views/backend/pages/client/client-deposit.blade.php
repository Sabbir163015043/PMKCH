@extends('backend.layouts.master')

@section('title')
Client Deposite - Dashboard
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
                <h1 class="m-0 text-dark">Client Deposite</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">All Client Deposite</li>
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
            <div class="col-lg-8 col-md-8 col-12">
                <!-- small box -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">All Client Deposite</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="category" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">#SL</th>
                                    <th width="20%">Name</th>
                                    <th width="10%">Phone</th>
                                    <th width="10%">Date</th>
                                    <th width="10%">Amount</th>
                                    <th width="10%">Remark</th>
                                    <th width="15%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clientDeposits as $key=>$client)
                                    @php
                                        $cl_info = App\Models\Admin\Client::find($client->client_id);
                                    @endphp
                                    @if($cl_info)
                                        <tr>
                                            <td>{{$loop->index+1}}</td>
                                            <td>{{ $cl_info->name }}</td>
                                            <td>{{ $cl_info->phone }}</td>
                                            <td>{{ \Carbon\Carbon::parse($client->deposit_date)->format('d-m-Y') }}</td>
                                            <td>{{ $client->deposit_amount }} Tk</td>
                                            <td>{{ $client->remark }}</td>
                                            <td>
                                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a>
                                                {{-- <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.client-deposit.delete',$client->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a> --}}

                                            </td>
                                        </tr>
                                        <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <form action="{{ route('admin.client-deposit.update',$client->id) }}" method="POST" enctype="multipart/form-data">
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
                                                                <label for="deposit_amount">Amount</label>
                                                                <input type="number" class="form-control" id="deposit_amount" name="deposit_amount" required value="{{ $client->deposit_amount }}" min="0">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="deposit_date">Date</label>
                                                                <input type="date" class="form-control" id="deposit_date" name="deposit_date" value="{{ \Carbon\Carbon::parse($client->deposit_date)->format('Y-m-d') }}">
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
            <div class="col-lg-4 col-md-4 col-12">
                <!-- small box -->
                <form action="{{ route('admin.client-deposit.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">New Deposite</h3>
                        </div>
                        <div class="card-body">

                            <div class="form-group">
                                <label for="name">Client</label>
                                <select class="form-control select2" style="width: 100%;" name="client_id">
                                    <option selected="selected" value="">Select Client</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="deposit_amount">Amount</label>
                                <input type="number" class="form-control" id="deposit_amount" name="deposit_amount" required value="0" min="0">
                            </div>

                            <div class="form-group">
                                <label for="deposit_date">Date</label>
                                <input type="date" class="form-control" id="deposit_date" name="deposit_date" value="{{ date('Y-m-d') }}">
                            </div>

                            <div class="form-group">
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

</script>
@endsection
