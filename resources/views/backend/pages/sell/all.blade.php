@extends('backend.layouts.master')

@section('title')
    Product Sell List - {{ $website->title }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <style>
        .new-user{
            position: absolute;
            margin: -4px 0 0px 65px;
        }
    </style>
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Posting Products</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Posting Products</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->
  @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
        <div class="card card-success">
            <div class="card-header">
              <div class="row">
                  <div class="col-10"><h3 class="card-title">All Posting Products</h3></div>
                  {{-- <div class="col-2">
                    <button type="button" class="btn btn-default btn-sm pull-right new-user" data-toggle="modal" data-target="#modal-lg"><i class="fa fa-plus"></i> New Posting</button>
                  </div> --}}
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ route('admin.product_sell_all') }}" method="GET">

                        <div class="row align-items-end">

                            <!-- From Date -->
                            <div class="col-md-2">
                                <label>From Date</label>
                                <input type="date" name="from_date" class="form-control"
                                    value="{{ request('from_date') }}">
                            </div>

                            <!-- To Date -->
                            <div class="col-md-2">
                                <label>To Date</label>
                                <input type="date" name="to_date" class="form-control"
                                    value="{{ request('to_date') }}">
                            </div>

                            <!-- Zone -->
                            <div class="col-md-2">
                                <label>Zone</label>
                                <select name="zone_id" id="zone_id" class="form-control select2">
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
                                <label>Branch</label>
                                <select name="branch_id" id="branch_id" class="form-control select2">
                                    <option value="">All Branch</option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-3">
                                <button class="btn btn-success">Filter</button>

                                <a href="{{ route('admin.product_sell_all') }}" class="btn btn-danger">
                                    Reset
                                </a>
                            </div>

                        </div>

                        </form>

                </div>

              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th width="1%">#SL</th>
                    <th width="7%">Name</th>
                    <th width="7%">QTY</th>
                    <th width="4%">Product Price</th>
                    <th width="4%">Total Price</th>
                    <th width="4%">Date</th>
                    <th width="6%">Note</th>
                    <th width="6%">Phone</th>
                    <th width="6%">Branch Name</th>
                    <th width="6%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($sells as $key=>$sell)
                        <tr>
                            @php
                                $product_ids = explode('|', $sell->product_id);
                                 $qtys = explode('|', $sell->qty);
                                 $t_price = explode('|', $sell->t_price);
                                $products = \App\Models\Backend\Product::whereIn('id', $product_ids)->get()->keyBy('id'); // keyBy id diye easy access
                            @endphp

                            <td>{{ $key+1 }}</td>

                            <td>
                                @php
                                    $names = [];
                                    foreach ($product_ids as $pid) {
                                        if(isset($products[$pid])) {
                                            $names[] = $products[$pid]->name;
                                        }
                                    }
                                @endphp

                                {{ implode(' | ', $names) }}
                            </td>
                            <td>{{ implode(' | ', $qtys) }}</td>
                            @php
                                $prices = explode('|', $sell->t_price);
                                $total = 0;

                                foreach ($prices as $price) {
                                    $total += (float)$price;
                                }
                            @endphp
                            <td>{{ implode(' | ', $t_price) }}</td>
                            <td>{{ $total }}</td>
                            <td>{{ $sell->created_at }}</td>
                            <td>{!! $sell->note !!}</td>
                            <td>{{ $sell->user->phone ?? 'N/A' }}</td>
                            <td>
                                @if($sell->user && $sell->user->branch)

                                    {{ $sell->user->branch->branch_name }}
                                    ({{ $sell->user->branch->branch_code ?? 'N/A' }})

                                @else

                                    N/A

                                @endif
                            </td>
                            <td>

                                <a href="" data-toggle="modal" data-target="#view_{{$key}}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>

                                @php
                                    $user = auth()->user();
                                    $isAdmin = in_array($user->id, [1,2]);
                                @endphp

                                @if($isAdmin || $sell->created_at->diffInHours(now()) < 2)
                                <a href="{{ route('admin.product_sell.edit',$sell->id) }}" class="btn btn-success btn-sm"><i class="fas fa-edit"></i></a>
                                @endif
                                @if($isAdmin)
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.product_sell.delete',$sell->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                                @endif
                            </td>
                        </tr>
                        <div class="modal fade" id="view_{{$key}}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Sell Details</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>

                             <div class="modal-body">

                                @php
                                    $product_ids = explode('|', $sell->product_id);
                                    $qtys        = explode('|', $sell->qty);
                                    $prices      = explode('|', $sell->price ?? '');
                                    $discounts   = explode('|', $sell->discount ?? '');
                                    $totals      = explode('|', $sell->t_price);

                                    $totalQty = 0;
                                    $totalDiscount = 0;
                                    $grandTotal = 0;
                                @endphp

                                <ul class="list-group">

                                    <!-- Header -->
                                    <li class="list-group-item d-flex justify-content-between bg-light font-weight-bold">
                                        <span style="flex:3; text-align:center;" >Product</span>
                                        <span style="flex:1; text-align:center;" >Qty</span>
                                        <span style="flex:2; text-align:right;">Price</span>
                                        <span style="flex:2; text-align:right;">Percentage </span>
                                        <span style="flex:2; text-align:right;">Discount</span>
                                        <span style="flex:2; text-align:right;">Total</span>
                                    </li>


                                    @php
                                        $percentages = explode('|', rtrim($sell->percentage ?? '', '|'));
                                    @endphp


                                    @foreach ($product_ids as $index => $pid)

                                        @php
                                            $qty      = (float) ($qtys[$index] ?? 0);
                                            $price    = (float) ($prices[$index] ?? 0);
                                            $percentage = (float) ($percentages[$index] ?? 0);
                                            $discount = (float) ($discounts[$index] ?? 0);
                                            $total    = (float) ($totals[$index] ?? 0);
                                            $totalQty += $qty;
                                            $totalDiscount += $discount;
                                            $grandTotal += $total;
                                        @endphp

                                        <li class="list-group-item d-flex justify-content-between align-items-center">

                                            <span style="flex:3; text-align:center;">
                                                {{ $products[$pid]->name ?? 'Unknown' }}
                                            </span>

                                            <span style="flex:1; text-align:center;" >{{ $qty }}</span>

                                            <span style="flex:2; text-align:right;" >{{ number_format($price, 2) }}</span>

                                            <span style="flex:2; text-align:right;" >  {{ number_format($percentage, 2) }}% </span>

                                            <span style="flex:2; text-align:right;" >{{ number_format($discount, 2) }}</span>

                                            <span style="flex:2; text-align:right;" >{{ number_format($total, 2) }}</span>

                                        </li>

                                    @endforeach

                                    <!-- TOTAL ROW -->
                                    <li class="list-group-item d-flex font-weight-bold bg-info text-white">

                                        <span style="flex:3; text-align:center;">Total</span>

                                        <span style="flex:1; text-align:center;">
                                            {{ $totalQty }}
                                        </span>

                                        <span style="flex:2;"></span>
                                        <span style="flex:2;"></span>

                                        <span style="flex:2; text-align:right;">
                                            {{ number_format($totalDiscount, 2) }}
                                        </span>

                                        <span style="flex:2; text-align:right;">
                                            {{ number_format($grandTotal, 2) }}
                                        </span>

                                    </li>

                                </ul>
                            </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>

                        </div>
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

    <script>

        $(document).ready(function () {

            // আগে destroy করবে
            if ($.fn.DataTable.isDataTable('#example1')) {
                $('#example1').DataTable().destroy();
            }

            // তারপর initialize
            $('#example1').DataTable({
                responsive: true,
                autoWidth: false,
            });

            // Select2
            $('.select2').select2();

            // Zone Change
            $('#zone_id').on('change', function () {

                let zoneId = $(this).val();

                $('#branch_id').html('<option value="">All Branch</option>');

                if(zoneId == ''){
                    return;
                }

                $.ajax({

                    url: "{{ url('admin/get-pbranches') }}/" + zoneId,

                    type: "GET",

                    success: function (response) {

                        if(response.length > 0){

                            $.each(response, function (key, branch) {

                                $('#branch_id').append(
                                    `<option value="${branch.id}">
                                        ${branch.branch_name}
                                    </option>`
                                );

                            });

                        }else{

                            $('#branch_id').html(
                                '<option value="">No Branch Found</option>'
                            );

                        }

                    },

                    error: function (xhr) {

                        console.log(xhr.responseText);

                        alert('Branch Load Failed');

                    }

                });

            });

        });

</script>

@endsection
