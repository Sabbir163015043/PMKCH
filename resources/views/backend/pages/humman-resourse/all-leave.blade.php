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
          <h1 class="m-0 text-dark">Leave Application</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">My Application</li>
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
                  <div class="col-10"><h3 class="card-title">All Application</h3></div>
                  <div class="col-2">
                    <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#modal-lg" style="margin-left: -40px;" ><i class="fas fa-cash-register"></i> Leave Application </button>
                  </div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th width="6%">#SL</th>
                    <th width="7%">Date</th>
                    <th width="7%">Title</th>
                    <th width="7%">Days</th>
                    <th width="7%">Name</th>
                    <th width="10%">Branch Info</th>
                    <th width="6%">Phone</th>
                    <th width="6%">Email</th>
                    <th width="6%">Status</th>
                    <th width="6%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($leaves as $key=>$leave)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $leave->created_at->format('d M Y, g:i A') }}</td>
                            <td>{{ $leave->title}}</td>
                            <td>{{ $leave->days}}</td>
                            <td>{{ $leave->user->name ?? 'No User' }}</td>
                            <td>
                                @if($leave->user && $leave->user->branch)

                                    {{ $leave->user->branch->branch_name }}
                                    ({{ $leave->user->branch->branch_code ?? 'N/A' }})

                                @else

                                    N/A

                                @endif
                            </td>
                            <td>{{ $leave->user->phone  ?? 'No Phone Number' }}</td>
                            <td>{{ $leave->user->email  ?? 'No Email' }}</td>
                            <td>
                                <span class="
                                    @if($leave->status == 'Pending') bg-info
                                    @elseif($leave->status == 'Approved') bg-primary
                                    @elseif($leave->status == 'Cancelled') bg-danger
                                    @elseif($leave->status == 'In Progress') bg-info
                                    @else bg-secondary
                                    @endif
                                    text-white px-2 py-1 rounded
                                ">
                                    {{ $leave->status }}
                                </span>
                            </td>
                            </td>
                            <td>
                                <a href="{{ route('admin.leave.view',$leave->id) }}" target="_blank" class="btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
                                {{-- @if($leave->status == 'Pending') --}}
                                <a href="{{ route('admin.leave.edit',$leave->id) }}" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $leave->id }}"><i class="fas fa-edit"></i></a>
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.leave.delete',$leave->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                                {{-- @endif --}}
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $leave->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">

                                    <form action="{{ route('admin.leave.update', $leave->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('POST')

                                         <div class="modal-header">
                                            <h5 class="modal-title">Edit leave</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="row g-3">

                                                <!-- Title -->
                                                <div class="form-group col-lg-4 col-md-4 col-12">
                                                    <label>Title</label>
                                                    <input type="text" class="form-control" name="title"
                                                        value="{{ $leave->title }}">
                                                </div>
                                                <!-- Days -->
                                                <div class="form-group col-lg-4 col-md-4 col-12">
                                                    <label>Days</label>
                                                    <input type="text" class="form-control" name="days"
                                                        value="{{ $leave->days }}">
                                                </div>
                                                <div class="form-group col-lg-4 col-md-4 col-12">
                                                    <label>Status</label>
                                                    <select class="form-control" name="status">
                                                        <option>---Select One---</option>
                                                        <option value="Pending" {{ $leave->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="Approved" {{ $leave->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                                                        <option value="Cancelled" {{ $leave->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                        <option value="In Progress" {{ $leave->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                                    </select>
                                                </div>

                                                <!-- Days -->
                                                <div class="form-group col-lg-6 col-md-6 col-12">
                                                    <label>Start Date</label>
                                                    <input type="date" class="form-control" name="start"
                                                        value="{{ $leave->start }}">
                                                </div>
                                                <!-- Days -->
                                                <div class="form-group col-lg-6 col-md-6 col-12">
                                                    <label>End Date</label>
                                                    <input type="date" class="form-control" name="end"
                                                        value="{{ $leave->end }}">
                                                </div>
                                                <!-- Details -->
                                                   <div class="form-group col-lg-12 col-md-12 col-12">
                                                        <label for="details">Details</label>
                                                        <textarea id="mytextarea" class="textarea" rows="10" name="details" placeholder="Place some text here" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {!! $leave->details !!}</textarea>
                                                        @if ($errors->has('details'))
                                                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                                Details is erquired.
                                                            </div>
                                                        @endif
                                                     </div>

                                                <!-- File Upload -->
                                                <div class="form-group col-lg-12 col-md-12 col-12">
                                                    <label>File</label>
                                                    <input type="file" class="form-control" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx">

                                                    @if($leave->file)
                                                        <small class="d-block mt-2">
                                                            <a href="{{ asset($leave->file) }}" target="_blank">View Current File</a>
                                                        </small>
                                                    @endif
                                                </div>


                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-save"></i> Update
                                            </button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Cancel
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
              </table>
            </div>
        </div>
    </div><!-- /.container-fluid -->
    @include('backend.pages.humman-resourse.create-leave')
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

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
