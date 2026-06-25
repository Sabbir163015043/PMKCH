@extends('backend.layouts.master')

@section('title')
Product Report - Dashboard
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
          <h1 class="m-0 text-dark">Product Report</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Product Report</li>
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
                <form action="{{ route('admin.report_product') }}" method="GET" class="mb-3">

                    <label>From:</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="form-control d-inline w-auto">

                    <label>To:</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="form-control d-inline w-auto">

                     <button type="submit" class="btn btn-success">
                        <i class="fa fa-search"></i> Filter
                    </button>

                    <a href="{{ route('admin.report_product') }}" class="btn btn-danger ml-2">Reset</a>
                    <button onclick="exportTableToExcel('example1','product_report')"
                    class="btn btn-info ml-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" viewBox="0 0 16 16">
                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5"/>
                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z"/>
                    </svg>
                    </button>

                </form>
                  <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th width="5%">#SL</th>
                            <th width="10%">Name</th>
                            <th width="10%">Company Name</th>
                            <th width="5%">Stock</th>
                            <th width="5%">Buying Price</th>
                            <th width="5%">Selling Price</th>
                            <th width="5%">Target Profit</th>
                            <th width="10%">Validation</th>
                            <th width="5%">Status</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $key=>$product)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->c_name }}</td>
                                    <td>{{ $product->qty }}</td>
                                    <td>{{ $product->p_price }}</td>
                                    <td>{{ $product->s_price }}</td>
                                    <td>
                                        {{ ($product->s_price - $product->p_price) * $product->qty }}
                                    </td>
                                    <td>{{ $product->validation }}</td>
                                    <td>
                                        @if($product->status == 1)
                                            <span class="right badge badge-success">Available</span>
                                        @else
                                            <span class="right badge badge-danger">Not Available</span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                            <tfoot>
                            <tr>
                            <th colspan="3" style="text-align:right">Total :</th>
                                <th>{{ $totalStock }}</th>
                                <th>{{ $totalBuying }}</th>
                                <th>{{ $totalSelling }}</th>
                                <th>{{ $totalProfit }}</th>
                                <th>{{ $totalQty ?? '' }}</th> <!-- optional -->
                            </tr>
                            </tfoot>
                        </tbody>
                    </table>

                </div>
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
            "lengthMenu": [[10,25,50,100, 500, -1], [10,25,50,100, 500, "All"]]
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



        function exportTableToExcel(tableID, filename = ''){
        var table = document.getElementById(tableID);

        // Clone table
        var cloneTable = table.cloneNode(true);



        // Fix footer totals manually (force inject values)
        var tfoot = cloneTable.getElementsByTagName('tfoot');
        if(tfoot.length > 0){
            var footerRow = tfoot[0].rows[0];
            // Make sure colspan is correct after removing image column
            if (document.querySelector('.total-stock')) {
                footerRow.querySelector('.total-stock').innerText =
                    document.querySelector('.total-stock').innerText;
            }
            if (document.querySelector('.total-buying')) {
                footerRow.querySelector('.total-buying').innerText =
                    document.querySelector('.total-buying').innerText;
            }
            if (document.querySelector('.total-selling')) {
                footerRow.querySelector('.total-selling').innerText =
                    document.querySelector('.total-selling').innerText;
            }
            if (document.querySelector('.total-profit')) {
                footerRow.querySelector('.total-profit').innerText =
                    document.querySelector('.total-profit').innerText;
            }
        }

        // Convert table HTML to Excel
        var html = cloneTable.outerHTML;
        var url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);

        var downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);

        filename = filename ? filename+'.xls' : 'product_report.xls';
        downloadLink.href = url;
        downloadLink.download = filename;

        downloadLink.click();
    }
    </script>
@endsection
