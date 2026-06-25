@extends('backend.layouts.master')

@section('title')
    {{ $website->title }}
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
                  <div class="col-2">
                    <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#modal-lg" style="margin-left: -20px;"><i class="fa fa-plus"></i> New Posting</button>
                  </div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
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
                                @if($sell->created_at->diffInHours(now()) < 1)
                                <a href="{{ route('admin.product_sell.edit',$sell->id) }}" class="btn btn-success btn-sm"><i class="fas fa-edit"></i></a>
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
                                    $product_ids = array_filter(explode('|', rtrim($sell->product_id ?? '', '|')));
                                    $qtys        = array_filter(explode('|', rtrim($sell->qty ?? '', '|')));
                                    $prices      = array_filter(explode('|', rtrim($sell->price ?? '', '|')));
                                    $discounts   = array_filter(explode('|', rtrim($sell->discount ?? '', '|')));
                                    $percentages = array_filter(explode('|', rtrim($sell->percentage ?? '', '|')));
                                    $totals      = array_filter(explode('|', rtrim($sell->t_price ?? '', '|')));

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
                                            $qty        = (float) ($qtys[$index] ?? 0);
                                            $price      = (float) ($prices[$index] ?? 0);
                                            $percentage = (float) ($percentages[$index] ?? 0);
                                            $total      = (float) ($totals[$index] ?? 0);

                                            $subtotal   = $qty * $price;
                                            $discount   = ($subtotal * $percentage) / 100;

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
    @include('backend.pages.sell.create')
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

        $(document).on('click', '.DiaAddBtn', function () {

            var html = '';

            html += '<tr>';

            html += '<td>\
                <select class="form-control select2 product" name="product_id[]" style="width:100%;">\
                <option selected>---Select One---</option>\
                @foreach ($all_products as $product)\
                <option value="{{ $product->id }}">{{ $product->name }}</option>\
                @endforeach\
                </select>\
            </td>';

            html += '<td><input type="number" name="qty[]" class="form-control qty" placeholder="QTY"></td>';

            html += '<td><input type="number" name="price[]" class="form-control price" placeholder="Price"></td>';

            html += '<td>\
                        <select name="percentage[]" class="form-control percentage">\
                            <option value="0" selected>0%</option>\
                            <option value="5">5%</option>\
                            <option value="10">10%</option>\
                        </select>\
                    </td>';

            html += '<td><input type="text" name="discount[]" class="form-control discount" placeholder="Discount" readonly></td>';

            html += '<td><input type="text" name="t_price[]" class="form-control t_price" placeholder="Total Price" readonly></td>';

            html += '<td class="text-center">\
                        <div class="btn-group">\
                            <button type="button" class="btn btn-sm btn-secondary DiaAddBtn">+</button>\
                            <button type="button" class="btn btn-sm btn-dark DiaRemoveBtn">-</button>\
                        </div>\
                    </td>';

            html += '</tr>';

            $('#diagnosis').append(html);

            $('#diagnosis tr:last .select2').select2();
        });

        $(document).on('click', '.DiaRemoveBtn', function () {

            $(this).closest('tr').remove();

        });


       $(document).on('keyup change', 'input[name="qty[]"], input[name="price[]"], select[name="percentage[]"]', function () {

        let row = $(this).closest('tr');

        let qty = parseFloat(row.find('input[name="qty[]"]').val()) || 0;
        let price = parseFloat(row.find('input[name="price[]"]').val()) || 0;
        let percentage = parseFloat(row.find('select[name="percentage[]"]').val()) || 0;

        let subtotal = qty * price;

        let discount = (subtotal * percentage) / 100;

        let total = subtotal - discount;

        row.find('input[name="discount[]"]').val(discount.toFixed(2));

        row.find('input[name="t_price[]"]').val(total.toFixed(2));

    });

    </script>
@endsection
