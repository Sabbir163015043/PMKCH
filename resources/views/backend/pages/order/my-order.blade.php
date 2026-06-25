@extends('backend.layouts.master')

@section('title')
My Order List - Dashboard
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
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th width="5%">#SL</th>
                    <th width="10%">Name</th>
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
                            <td>{{ $order->user->name }}</td>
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
                                    {{ $order->unit_price  }}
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
                                {{-- Hide all buttons if Cancelled --}}
                                @if($order->status != 4)

                                    @if($order->created_at->diffInHours(now()) < 12)
                                        <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif

                                    @if($order->created_at->diffInHours(now()) < 12)
                                        <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.order.delete',$order->id) }}" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    @endif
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

                                                <input type="hidden" name="status" value="{{ $order->status }}">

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

    </script>
@endsection
