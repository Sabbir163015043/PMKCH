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
          <h1 class="m-0 text-dark">Issue Details</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Issue Details</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
        <div class="card card-success">
            <div class="card-header">
              <div class="row">
                  <div class="col-10 d-flex justify-content-center"><h2 class="card-title text-center">Issue Details</h2></div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card">
                <div class="card-body">
                    <!-- Row 1 -->
                    <div class="row mb-2">
                        <div class="col-md-6 d-flex">
                            <strong style="min-width:120px;">Issue Number</strong> :
                            <span class="ms-2"> &nbsp; # {{ $support->id }}</span>
                        </div>

                        <div class="col-md-6 d-flex">
                            <strong style="min-width:120px;">Date</strong> :
                            <span class="ms-2" > &nbsp; {{ $support->created_at->format('d M Y, g:i A') }}</span>
                        </div>
                    </div>
                    <!-- Row 2 -->
                    <div class="row mb-2">
                        <div class="col-md-6 d-flex">
                            <strong style="min-width:120px;">Privacy</strong> :
                            <span class="ms-2"> &nbsp; {{ $support->privacy }}</span>
                        </div>

                        <div class="col-md-6 d-flex">
                            <strong style="min-width:120px;">Contact</strong> :
                            <span class="ms-2"> &nbsp; {{ $support->mobile_number ?? 'No Number' }}</span>
                        </div>
                    </div>

                    <!-- Row 3 -->
                    <div class="row mb-2">
                        <div class="col-md-6 d-flex">
                            <strong style="min-width:120px;">Assigned By</strong> :
                            <span class="ms-2"> &nbsp;  {{ $support->user->name ?? 'No User' }}</span>
                        </div>

                        <div class="col-md-6 d-flex">
                            <strong style="min-width:120px;">Person & Branch </strong> :
                            <span class="ms-2">&nbsp; {{ $support->person }} &
                                 @if($support->user && $support->user->branch)

                                    {{ $support->user->branch->branch_name }}
                                    ({{ $support->user->branch->branch_code ?? 'N/A' }})

                                @else

                                    N/A

                                @endif
                            </span>
                        </div>
                    </div>
                    <!-- Row 3 -->
                    <div class="row mb-2">
                        <div class="col-6 d-flex align-items-center">
                            <strong style="min-width:120px;">File</strong> :

                            <div class="ms-2">
                                <a href="{{ asset($support->file) }}" target="_blank"
                                class="d-inline-flex align-items-center border rounded px-3 py-1 text-decoration-none">

                                    <i class="fas fa-file me-2 text-primary"></i>
                                    <span>View Attachment</span>
                                </a>
                            </div>
                        </div>
                         <div class="col-md-6 d-flex">
                            <strong style="min-width:120px;">Status</strong> :
                            <span class="ms-2">&nbsp; {{ $support->action }}</span>
                        </div>
                    </div>

                    <!-- Details (Full Width) -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <strong>Details :</strong>
                            <p class="mt-2 mb-0">
                                {!! $support->details !!}.
                            </p>
                        </div>
                    </div>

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
