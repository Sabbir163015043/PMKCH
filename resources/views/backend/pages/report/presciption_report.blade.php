@extends('backend.layouts.master')

@section('title')
    Presciption List - {{ $website->title }}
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
          <h1 class="m-0 text-dark">Presciption</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Presciption</li>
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
            <!-- /.card-header -->
            <div class="card mb-3">
                <div class="card-body">

                    <form action="{{ route('admin.report_presciption') }}" method="GET">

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
                                <select name="branch_id" id="branch_id" class="form-control">
                                    <option value="">All Branch</option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-3">
                                <button class="btn btn-success">Filter</button>

                                <a href="{{ route('admin.report_presciption') }}" class="btn btn-danger">
                                    Reset
                                </a>
                            </div>

                        </div>

                        </form>

                </div>
            </div>

            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <tr>
                            <th width="5%">#SL</th>
                            <th width="20%">Paitent Name</th>
                            <th width="20%">Created By</th>
                            <th width="10%">Branch Name</th>
                            <th width="5%">Age</th>
                            <th width="5%">Phone</th>
                            <th width="5%">Card Number</th>
                            <th width="5%">Date</th>
                            <th width="15%">Action</th>
                        </tr>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($presciptions as $key=>$presciption)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{ optional($presciption->patient)->name }}</td>
                            <td>{{ optional($presciption->user)->name }}</td>
                            <td>
                                @if($presciption->user && $presciption->user->branch)

                                    {{ $presciption->user->branch->branch_name }}
                                    ({{ $presciption->user->branch->branch_code ?? 'N/A' }})

                                @else

                                    No Branch

                                @endif
                            </td>
                            <td>{{ optional($presciption->patient)->age }}</td>
                            <td>{{ optional($presciption->patient)->phone }}</td>
                            <td>{{ optional($presciption->patient)->card_number }}</td>
                            <td>{{ $presciption->created_at->format('d-m-Y') }}</td>
                            <td>
                                <a href="{{ route('admin.presciption.view',$presciption->id) }}" class="btn btn-success btn-sm" target="_blank"><i class="fas fa-eye"></i></a>
                                @if($presciption->created_at->diffInHours(now()) < 24)
                                    <a href="{{ route('admin.presciption.edit',$presciption->id) }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                                @if($presciption->created_at->diffInHours(now()) < 24)
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.presciption.delete',$presciption->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                                @endif
                            </td>
                        </tr>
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

        $(document).on('click', '.DiaAddBtn', function () {

            var html = '';

            html += '<tr>';

            html += '<td>\
            <select class="form-control select2 product" name="product_id[]" style="width:100%;">\
            <option selected>---Select One---</option>\
            @foreach ($products as $product)\
            <option value="{{ $product->id }}">{{ $product->name }}</option>\
            @endforeach\
            </select>\
            </td>';

            html += '<td><input type="text" name="time[]" class="form-control" placeholder="Time"></td>';

            html += '<td><input type="text" name="days[]" class="form-control" placeholder="Total Days"></td>';

            html += '<td><input type="text" name="comments[]" class="form-control" placeholder="Note :"></td>';

            html += '<td class="text-center">\
                    <button type="button" class="btn btn-sm btn-primary DiaAddBtn">+</button>\
                    <button type="button" class="btn btn-sm btn-danger DiaRemoveBtn">-</button>\
                    </td>';

            html += '</tr>';

            $('#diagnosis').append(html);

            // 🔥 নতুন row এর select2 activate
            $('.select2').select2();

        });

        $(document).on('click', '.DiaRemoveBtn', function () {

            $(this).closest('tr').remove();

        });

    </script>
    <script>
           $('#zone_id').on('change', function () {

            let zoneId = $(this).val();

            $('#branch_id').html('<option value="">Select Branch</option>');

            if (!zoneId) return;

            $.ajax({
                url: "{{ url('admin/get-pbranches') }}/" + zoneId,
                type: 'GET',

                success: function (res) {

                    if (!res.length) {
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
                    console.log(xhr.responseText);
                    alert('Server Error');
                }
            });

});
    </script>

@endsection
