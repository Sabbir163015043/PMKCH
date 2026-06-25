@extends('backend.layouts.master')

@section('title')
Order List - Dashboard
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
{{-- select2 --}}
<link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <style>
        .new-user{
            position: absolute;
            margin: -4px 0 0px 65px;
        }
        .btn-text-color{
            color: #000 !important;
        }
    </style>
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Order List</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Orders</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
        <div class="card card-success">
            <!-- /.card-header -->
            <div class="card-body">
              <div class="card mb-3">
                <div class="card-body">
                    <form action="{{ route('admin.order_monthly') }}" method="GET">
                        <div class="row align-items-end">
                            <!-- From Date -->
                            <div class="col-md-2">
                                <label>From</label>
                                <input type="date" name="start_date"
                                    value="{{ request('start_date') }}"
                                    class="form-control">
                            </div>

                            <!-- To Date -->
                            <div class="col-md-2">
                                <label>To</label>
                                <input type="date" name="end_date"
                                    value="{{ request('end_date') }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label>Zone</label>
                                <select name="zone_id" id="zone_id" class="form-control">
                                    <option value="">Select Zone</option>
                                    @foreach($zones as $zone)
                                        <option value="{{ $zone->id }}"
                                            {{ request('zone_id') == $zone->id ? 'selected' : '' }}>
                                            {{ $zone->branch_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label>Branch</label>
                                <select name="branch_id" id="branch_id" class="form-control">
                                    <option value="">Select Branch</option>
                                </select>
                            </div>

                            <!-- Status -->
                            <div class="col-md-2">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">All</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Processing</option>
                                    <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Shiped</option>
                                    <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Delivered</option>
                                    <option value="4" {{ request('status') == '4' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-search"></i> Filter
                                </button>

                                <a href="{{ route('admin.order_monthly') }}" class="btn btn-danger">
                                    Reset
                                </a>

                                <button type="button"
                                    onclick="exportTableToExcel('example1','order_report')"
                                    class="btn btn-info ml-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" viewBox="0 0 16 16">
                                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5"/>
                                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z"/>
                                    </svg>
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th width="5%">#SL</th>
                    <th width="10%">Name</th>
                    <th width="10%">Branch Info </th>
                    <th width="10%">Phone</th>
                    <th width="10%">Email</th>
                    <th width="10%">Product Name</th>
                    <th width="5%">Unit Selling Price</th>
                    <th width="5%">Qty</th>
                    <th width="10%">Total Selling Price</th>
                    <th width="5%">Unit Buying Price</th>
                    <th width="10%">Total Buying Price</th>
                    <th width="10%">Profit</th>
                    <th width="5%">Status</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $key=>$order)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>
                                @if($order->user && $order->user->branch)

                                    {{ $order->user->branch->branch_name }}
                                    ({{ $order->user->branch->branch_code ?? 'N/A' }})

                                @else

                                    No Branch

                                @endif
                            </td>
                            <td>{{ $order->user->phone }}</td>
                            <td>{{ $order->user->email }}</td>
                            <td>
                                @if($order->product)
                                    {{ $order->product->name }}
                                @else
                                    Product Removed
                                @endif
                            </td>
                            <td>
                                 @if($order->product)
                                    {{ $order->unit_price}}
                                @else
                                    Product Removed
                                @endif
                            </td>
                            <td>{{ $order->qty }}</td>
                            <td>{{ $order->total_price }}</td>
                            <td>{{ $order->product->p_price }}</td>
                            <td>{{ number_format($order->product->p_price * $order->qty, 2) }}</td>
                            <td>
                                        {{ number_format($order->total_price - ($order->product->p_price * $order->qty), 2) }}

                            </td>
                            <td>
                                 @if($order->status == 0)
                                    <span class="badge badge-secondary">Pending</span>

                                @elseif($order->status == 1)
                                    <span class="badge badge-info">Processing</span>

                                @elseif($order->status == 2)
                                    <span class="badge badge-primary">Shipped</span>

                                @elseif($order->status == 3)
                                    <span class="badge badge-success">Delivered</span>

                                @elseif($order->status == 4)
                                    <span class="badge badge-danger">Cancelled</span>

                                @endif
                            </td>
                        </tr>
                        <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <form action="{{ route('admin.order.update',$order->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Order Edit</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        </div>
                                        <div class="modal-body">

                                            <div class="form-group">
                                                <label for="note">Note</label>
                                                <textarea class="form-control" rows="5" name="note" placeholder="Place some text here">{{ $order->note }}</textarea>
                                                @if ($errors->has('note'))
                                                    <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                    Order note is Required.
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <label for="title">Order Status</label>
                                                <select class="form-control select2" style="width: 100%;" name="status">
                                                    @foreach ($orders as $order)
                                                    <option value="">---Select One---</option>

                                                        <option value="0" {{ $order->status == 0 ? 'selected' : '' }}>
                                                            Pending
                                                        </option>

                                                        <option value="1" {{ $order->status == 1 ? 'selected' : '' }}>
                                                            Processing
                                                        </option>

                                                        <option value="2" {{ $order->status == 2 ? 'selected' : '' }}>
                                                            Shipped
                                                        </option>

                                                        <option value="3" {{ $order->status == 3 ? 'selected' : '' }}>
                                                            Delivered
                                                        </option>

                                                        <option value="4" {{ $order->status == 4 ? 'selected' : '' }}>
                                                            Cancelled
                                                        </option>
                                                    @endforeach
                                                </select>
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
                    @endforeach

                        <tfoot>
                            <tr>
                                <th colspan="6" style="text-align:right">Total:</th>
                                <th>
                                    {{ number_format($orders->sum(function($o){ return $o->product ? $o->product->s_price : 0; }), 2) }}
                                </th>
                                <th>
                                    {{ number_format($orders->sum('qty'), 2) }}
                                </th>
                                <th>
                                    {{ number_format($orders->sum('total_price'), 2) }}
                                </th>
                                <th>
                                    {{ number_format($orders->sum(function($o){ return $o->product ? $o->product->p_price : 0; }), 2) }}
                                </th>
                                <th>
                                    {{ number_format($orders->sum(function($o){ return $o->product ? $o->product->p_price * $o->qty : 0; }), 2) }}
                                </th>
                                <th>
                                     {{ number_format($orders->sum(function($o){ return $o->total_price - ($o->product ? $o->product->p_price * $o->qty : 0); }), 2) }}
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                </tbody>
              </table>
            </div>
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

<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

    <script>
        $(function () {
          $("#example1").DataTable({
            "responsive": true,
            "autoWidth": false,

            "pageLength": 10,
            "lengthMenu": [[10,25,50,100, 500, 1000, -1], [10,25,50,100, 500, 1000, "All"]]
          });
          $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
          });
        });

        $(function () {
            $('.select2').select2();
        });

        // this function for image show when select image to upload database------------
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e){
                    $('#photo')
                        .attr('src', e.target.result)
                        .width(80)
                        .height(80);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

          function exportTableToExcel(tableID, filename = '') {
            var table = document.getElementById(tableID);
            if (!table) {
                alert("Table not found!");
                return;
            }

            // Clone table
            var cloneTable = table.cloneNode(true);



            // Convert table to Excel using Blob for reliability
            var html = cloneTable.outerHTML;
            var blob = new Blob([html], { type: 'application/vnd.ms-excel' });
            var url = URL.createObjectURL(blob);

            var downloadLink = document.createElement("a");
            downloadLink.href = url;
            downloadLink.download = filename ? filename + '.xls' : 'order_report.xls';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            URL.revokeObjectURL(url);
        }

</script>
<script>

$('#zone_id').on('change', function () {

    let zoneId = $(this).val();

    $('#branch_id').html('<option value="">Select Branch</option>');

    if (!zoneId) return;

    $.ajax({
        url: "{{ url('admin/get-branches') }}/" + zoneId,
        type: 'GET',

        success: function (res) {

            console.log(res); // debug

            if (!res || res.length === 0) {
                $('#branch_id').html('<option value="">No Branch Found</option>');
                return;
            }

            $.each(res, function (i, branch) {
                $('#branch_id').append(`
                    <option value="${branch.id}">
                        ${branch.branch_name}
                    </option>
                `);
            });
        },

        error: function (xhr) {
            console.log(xhr.responseText); // real error দেখাবে
            alert('Server Error! Check console.');
        }
    });

});
</script>
@endsection
