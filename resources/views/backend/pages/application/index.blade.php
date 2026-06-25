@extends('backend.layouts.master')

@section('title')
    Application Candidate - Dashboard
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Application Candidate</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Application</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-12 col-md-12 col-12">
          <!-- small box -->
          <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">All Application</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="imageTbl" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th width="5%">#SL</th>
                  <th width="15%">Name</th>
                  <th width="10%">Experiense</th>
                  <th width="15%">Organization</th>
                  <th width="10%">Phone</th>
                  <th width="15%">Subject</th>
                  <th width="15%">Resume</th>
                  <th width="15%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $key=>$application)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{ $application->name }}</td>
                            <td>{{ $application->experience }}</td>
                            <td>{{ $application->organization }}</td>
                            <td>{{ $application->phone }}</td>
                            <td>{{ $application->subject }}</td>
                            <td>
                                <a href="{{ URL::to($application->resume) }}" target="_blank"> Download/View Resume </a>
                            </td>
                            <td>
                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-eye"></i></a>
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.application.delete',$application->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                            </td>
                        </tr>
                         <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">View Application</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                                Full Name : 
                                                </div>
                                                <div class="col-sm">
                                                    {{ $application->name }}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                                Application Subject : 
                                                </div>
                                                <div class="col-sm">
                                                    {{ $application->subject }}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                                Running Organization :
                                                </div>
                                                <div class="col-sm">
                                                {{ $application->organization }}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                                Date Of Birth :
                                                </div>
                                                <div class="col-sm">
                                                 {{ \Carbon\Carbon::parse($application->date)->format('d M, Y')}}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                                Total Experience : 
                                                </div>
                                                <div class="col-sm">
                                                {{ $application->experience }}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                               Email Address : 
                                                </div>
                                                <div class="col-sm">
                                                {{ $application->address }}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                                Phone Number : 
                                                </div>
                                                <div class="col-sm">
                                                {{ $application->phone }}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                                View/Download Resume
                                                </div>
                                                <div class="col-sm">
                                                <a href="{{ URL::to($application->resume) }}" target="_blank"> Download/View Resume </a>
                                                </div>
                                            </div>
                                        </div>

                                        
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success">Update</button>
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
        
    </div>
  </section>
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
          $("#imageTbl").DataTable({
            "responsive": true,
            "autoWidth": false,
          });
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

        $(function () {
            $('.select2').select2();
        });
    </script>
@endsection
