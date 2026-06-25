@extends('backend.layouts.master')

@section('title')
Individual Member Information- Dashboard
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
        <div class="col-sm-12 text-center">
          <h1 class="m-0 text-dark">Individual Member Information</h1>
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
                <div class="row">

                    <!-- Member Image -->
                    <div class="col-md-3 text-center">

                        <img src="{{ URL::to($member->image) }}"
                        style="width:180px;height:180px;border-radius:10px;border:2px solid #ddd;">

                        <h4 style="margin-top:15px;">{{ $member->name }}</h4>
                        <h6 style="margin-top:5px;">{{ $member->status_member }}</h6>

                    </div>


                    <!-- Member Information -->
                    <div class="col-md-9">

                        <table class="table table-bordered">

                            <tr>
                                <th width="30%">Phone</th>
                                <td>{{ $member->phone }}</td>
                            </tr>

                            <tr>
                                <th>Card Number</th>
                                <td>{{ $member->card_number }}</td>
                            </tr>

                            <tr>
                                <th>Age</th>
                                <td>{{ $member->age }}</td>
                            </tr>

                            <tr>
                                <th>Sex</th>
                                <td>{{ $member->sex }}</td>
                            </tr>

                            <tr>
                                <th>Marital Status</th>
                                <td>{{ $member->marital_status }}</td>
                            </tr>

                        </table>

                    </div>

                </div>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th width="5%">#SL</th>
                    <th width="20%">Date </th>
                    <th width="6%">Action</th>
                </tr>
                </thead>
                <tbody>
                     @forelse($member->prescriptions as $key => $prescription)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $prescription->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.presciption.view',$prescription->id) }}" class="btn btn-success btn-sm" target="_blank">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No Prescription Found</td>
                        </tr>
                    @endforelse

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
