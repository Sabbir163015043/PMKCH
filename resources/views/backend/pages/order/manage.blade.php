@extends('backend.layouts.master')

@section('title')
All Order List - Dashboard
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
            <li class="breadcrumb-item active">All Posts</li>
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
                <div class="card-body">
                    <form action="{{ route('admin.order') }}" method="GET">

                        <div class="row align-items-center g-2">

                            <!-- Date From -->
                            <div class="col-md-2">
                                <input type="date"
                                    name="start_date"
                                    value="{{ request('start_date') }}"
                                    class="form-control form-control-sm"
                                    placeholder="From">
                            </div>

                            <!-- Date To -->
                            <div class="col-md-2">
                                <input type="date"
                                    name="end_date"
                                    value="{{ request('end_date') }}"
                                    class="form-control form-control-sm"
                                    placeholder="To">
                            </div>

                            <!-- Zone -->
                            <div class="col-md-2">
                                <select name="zone_id"
                                        id="zone_id"
                                        class="form-control form-control-sm select2">
                                    <option value="">All Zone</option>
                                    @foreach($zones as $zone)
                                        <option value="{{ $zone->id }}"
                                            {{ request('zone_id') == $zone->id ? 'selected' : '' }}>
                                            {{ $zone->branch_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Branch -->
                            <div class="col-md-2">
                                <select name="branch_id"
                                        id="branch_id"
                                        class="form-control form-control-sm select2">
                                    <option value="">All Branch</option>
                                </select>
                            </div>

                            <!-- Status -->
                            <div class="col-md-2">
                                <select name="status"
                                        class="form-control form-control-sm select2">
                                    <option value="">All Status</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Processing</option>
                                    <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Shipped</option>
                                    <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Delivered</option>
                                    <option value="4" {{ request('status') == '4' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-2 d-flex gap-1">

                                <button type="submit" class="btn btn-success btn-sm w-50">
                                    <i class="fa fa-search"></i>
                                </button>

                                <a href="{{ route('admin.order') }}" class="btn btn-danger btn-sm w-50">
                                    Reset
                                </a>

                            </div>

                        </div>
                    </form>
                    <br>

              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th width="5%">#SL</th>
                    <th width="10%">Branch Info</th>
                    <th width="10%">Phone</th>
                    <th width="10%">Email</th>
                    <th width="5%">Image</th>
                    <th width="10%">Product Name</th>
                    <th width="5%">Unit Price</th>
                    <th width="5%">Qty</th>
                    <th width="10%">Total Price</th>
                    <th width="15%">Note</th>
                    <th width="5%">Status</th>
                    <th width="10%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $key=>$order)
                        <tr>
                            <td>{{ $key+1 }}</td>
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
                                    <img src="{{ URL::to($order->product->image) }}" alt="{{ $order->product->name }}" style="height: 60px; width: 60px;">
                                @else
                                    No Image
                                @endif
                            </td>
                            <td>
                                @if($order->product)
                                    {{ $order->product->name }}
                                @else
                                    Product Removed
                                @endif
                            </td>
                            <td>
                                 @if($order->product)
                                    {{ $order->product->s_price  }}
                                @else
                                    Product Removed
                                @endif
                            </td>
                            <td>{{ $order->qty }}</td>
                            <td>{{ $order->total_price }}</td>
                            <td>{!! $order->note !!}</td>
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
                            <td>
                                <a href="{{ route('admin.order.view',$order->id) }}" class="btn btn-success btn-sm" target="_blank"><i class="fas fa-eye"></i></a>
                                @if($order->created_at->diffInHours(now()) < 36 && auth()->id() == 1)
                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a>
                                @endif
                                @if($order->created_at->diffInHours(now()) < 36 && auth()->id() == 1)
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.order.delete',$order->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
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

                                            <div class="text-center mb-3">
                                                @if($order->product)
                                                    <img src="{{ URL::to($order->product->image) }}"
                                                        alt="{{ $order->product->name }}"
                                                        style="height:80px;width:80px;">
                                                    <h5 class="mt-2">{{ $order->product->name }}</h5>
                                                @else
                                                    <p class="text-danger">Product Removed</p>
                                                @endif
                                            </div>

                                            <div class="form-group">
                                                <label>Unit Price</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $order->product ? $order->product->s_price : 0 }}" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label>Order QTY</label>
                                                <input type="number" name="qty" id="qty_{{$key}}"
                                                    class="form-control qty-input"
                                                    data-price="{{ $order->product ? $order->product->s_price : 0 }}"
                                                    data-target="total_{{$key}}"
                                                    value="{{ $order->qty }}" min="1">
                                            </div>

                                            <div class="form-group">
                                                <label>Total Price</label>
                                                <input type="text" id="total_{{$key}}" class="form-control"
                                                    value="{{ $order->total_price }}" readonly>
                                            </div>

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
    $(document).ready(function () {

    $('#zone_id').on('change', function () {

        let zone_id = $(this).val();

        $('#branch_id').html('<option value="">Loading...</option>');

        if(zone_id){

            $.ajax({
                url: "{{ route('admin.get.branches') }}",
                type: "GET",
                data: { zone_id: zone_id },

                success: function (data) {

                    let options = '<option value="">All Branch</option>';

                    $.each(data, function (key, branch) {
                        options += `
                            <option value="${branch.id}">
                                ${branch.branch_name} (${branch.branch_code ?? 'N/A'})
                            </option>
                        `;
                    });

                    $('#branch_id').html(options);

                    // 🔥 select2 refresh important
                    $('#branch_id').trigger('change.select2');
                }
            });

        } else {
            $('#branch_id').html('<option value="">All Branch</option>');
        }

    });

});

    </script>
@endsection
