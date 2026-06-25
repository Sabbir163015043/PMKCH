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
          <h1 class="m-0 text-dark">Work List(Daily)</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Work List(Daily)</li>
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
                  <div class="col-10"><h3 class="card-title">All Work List(Daily)</h3></div>
                  <div class="col-2">
                    <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#modal-lg" style="margin-left: -20px;"><i class="fa fa-plus"></i> New Posting</button>
                  </div>
              </div>
            </div>


            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ route('admin.all_work') }}" method="GET">
                    <div class="row align-items-end mb-4">
                        <!-- From Date -->
                        <div class="col-md-2">
                            <label>From Date</label>

                            <input type="date"
                                name="from_date"
                                class="form-control"
                                value="{{ request('from_date') }}">
                        </div>

                        <!-- To Date -->
                        <div class="col-md-2">
                            <label>To Date</label>

                            <input type="date"
                                name="to_date"
                                class="form-control"
                                value="{{ request('to_date') }}">
                        </div>

                        <!-- Zone -->
                        <div class="col-md-2">
                            <label>Zone</label>

                            <select name="zone_id"
                                    id="zone_id"
                                    class="form-control select2">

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

                            <select name="branch_id"
                                    id="branch_id"
                                    class="form-control select2">

                                <option value="">All Branch</option>

                            </select>
                        </div>

                        <!-- Button -->
                        <div class="col-md-3">

                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-filter"></i> Filter
                            </button>

                            <a href="{{ route('admin.all_work') }}"
                            class="btn btn-danger">

                            Reset

                            </a>

                        </div>

                    </div>

                </form>

                <div class="row mb-3">
                    <div class="table-responsive">
                        <table id="workTable" class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th width="1%">#SL</th>
                                <th width="6%">Branch Name</th>
                                <th width="4%">Date</th>
                                <th width="6%">Note</th>
                                <th width="6%">Phone</th>
                                <th width="6%">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach ($works as $key=>$work)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>
                                            @if($work->user && $work->user->branch)

                                                {{ $work->user->branch->branch_name }}
                                                ({{ $work->user->branch->branch_code ?? 'N/A' }})

                                            @else

                                                N/A

                                            @endif
                                        </td>
                                        <td>{{ $work->created_at }}</td>
                                        <td>{!! Str::limit($work->details, 100) !!}</td>
                                        <td>{{ $work->user->phone ?? 'N/A' }}</td>
                                        <td>

                                            <a href="" data-toggle="modal" data-target="#view_{{$key}}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('admin.branch_work.edit',$work->id) }}" class="btn btn-success btn-sm"><i class="fas fa-edit"></i></a>
                                            <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.branch_work.delete',$work->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>

                                        </td>
                                    </tr>
                                    <div class="modal fade" id="view_{{$key}}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Works Details(Daily)</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>

                                                <div class="modal-body">
                                                    <ul class="list-group">

                                                        <li class="list-group-item d-flex justify-content-between">
                                                            <strong>Branch Name</strong>
                                                            <span>{{ $work->user->branch_name ?? 'N/A' }}</span>
                                                        </li>
                                                        <li class="list-group-item d-flex justify-content-between">
                                                            <strong>Date</strong>
                                                            <span>{{ $work->created_at->format('d M Y') }}</span>
                                                        </li>

                                                        <li class="list-group-item d-flex justify-content-between">
                                                            <strong>Phone</strong>
                                                            <span>{{ $work->user->phone ?? 'N/A' }}</span>
                                                        </li>

                                                        <li class="list-group-item">
                                                            <strong>Details</strong>
                                                            <p class="mt-2 mb-0">
                                                                {!! $work->details !!}
                                                            </p>
                                                        </li>

                                                        <li class="list-group-item d-flex justify-content-between">
                                                            <strong>File </strong>
                                                            <span><a href="{{ asset($work->file) }}" target="_blank">Working File</a></span>
                                                        </li>

                                                    </ul>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    </div><!-- /.container-fluid -->
    @include('backend.pages.work.create')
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

    // DataTable
    $('#workTable').DataTable({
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
