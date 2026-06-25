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
          <h1 class="m-0 text-dark">Issue</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All  Issue</li>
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
                  <div class="col-10"><h3 class="card-title">All Issues</h3></div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th width="6%">#SL</th>
                    <th width="7%">Date</th>
                    <th width="7%">Assigned By</th>
                    <th width="4%">File</th>
                    <th width="6%">Privacy</th>
                    <th width="6%">Priority</th>
                    <th width="6%">Branch Name</th>
                    <th width="6%">Person</th>
                    <th width="6%">Contact</th>
                    <th width="6%">Status</th>
                    <th width="6%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($supports as $key=>$support)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $support->created_at->format('d M Y, g:i A') }}</td>
                            <td>{{ $support->user->name ?? 'No User' }}</td>
                            <td>
                                <a href="{{ asset($support->file) }}" target="_blank">View File</a>
                            </td>
                            <td>{{ $support->privacy }}</td>
                            <td>{{ $support->priority }}</td>
                            <td>
                                @if($support->user && $support->user->branch)

                                    {{ $support->user->branch->branch_name }}
                                    ({{ $support->user->branch->branch_code ?? 'N/A' }})

                                @else

                                    N/A

                                @endif
                            </td>
                            <td>{{ $support->person }}</td>
                            <td>{{ $support->mobile_number ?? 'No Number' }}</td>
                            <td>
                                <span class="
                                    @if($support->action == 'Pending') bg-info
                                    @elseif($support->action == 'Solved') bg-primary
                                    @elseif($support->action == 'Closed') bg-success
                                    @elseif($support->action == 'Cancelled') bg-danger
                                    @elseif($support->action == 'In Progress') bg-warning
                                    @else bg-secondary
                                    @endif
                                    text-white px-2 py-1 rounded
                                ">
                                    {{ $support->action }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.list_view_details',$support->id) }}" target="_blank" class="btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
                                <a href="#" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $support->id }}"><i class="fas fa-edit"></i></a>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $support->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">

                                    <form action="{{ route('admin.asigned_support.update', $support->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('POST')

                                         <div class="modal-header">
                                            <h5 class="modal-title">Edit Issue</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="row g-3">

                                                <!-- Issue Date -->
                                                <div class="col-md-4">
                                                    <label>Issue Date</label>
                                                    <input type="datetime-local" class="form-control" name="date"
                                                        value="{{ $support->date ?? date('Y-m-d\TH:i') }}" readonly>
                                                </div>

                                                <!-- Contact Person -->
                                                <div class="col-md-4">
                                                    <label>Contact Person</label>
                                                    <input type="text" class="form-control" name="person"
                                                        value="{{ $support->person }}">
                                                </div>

                                                <!-- Mobile -->
                                                <div class="col-md-4">
                                                    <label>Mobile Number</label>
                                                    <input type="text" class="form-control" name="mobile_number"
                                                        value="{{ $support->mobile_number }}">
                                                </div>

                                                <!-- Assigned By -->
                                                <div class="col-md-4">
                                                    <label>Assigned By</label>
                                                    <select class="form-control" name="user_id">
                                                        <option>---Select One---</option>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}"
                                                                {{ $support->user_id == $user->id ? 'selected' : '' }}>
                                                                {{ $user->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Privacy -->
                                                <div class="col-md-4">
                                                    <label>Privacy</label>
                                                    <select class="form-control" name="privacy">
                                                        <option>---Select One---</option>
                                                        <option value="Internal" {{ $support->privacy == 'Internal' ? 'selected' : '' }}>Internal</option>
                                                        <option value="Externel" {{ $support->privacy == 'Externel' ? 'selected' : '' }}>Externel</option>
                                                    </select>
                                                </div>

                                                <!-- Priority -->
                                                <div class="col-md-4">
                                                    <label>Priority</label>
                                                    <select class="form-control" name="priority">
                                                        <option>---Select One---</option>
                                                        <option value="Normal" {{ $support->priority == 'Normal' ? 'selected' : '' }}>Normal</option>
                                                        <option value="Low" {{ $support->priority == 'Low' ? 'selected' : '' }}>Low</option>
                                                        <option value="Urgent" {{ $support->priority == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                                                    </select>
                                                </div>

                                                <!-- Details -->
                                                   <div class="col-md-12">
                                                        <label for="details">Description</label>
                                                        <textarea id="mytextarea" class="textarea" rows="10" name="details" placeholder="Place some text here" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {!! $support->details !!}</textarea>
                                                        @if ($errors->has('details'))
                                                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                                Post description is erquired.
                                                            </div>
                                                        @endif
                                                     </div>

                                                <!-- File Upload -->
                                                <div class="col-md-4">
                                                    <label>File</label>
                                                    <input type="file" class="form-control" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx">

                                                    @if($support->file)
                                                        <small class="d-block mt-2">
                                                            <a href="{{ asset($support->file) }}" target="_blank">View Current File</a>
                                                        </small>
                                                    @endif
                                                </div>

                                                <!-- Link -->
                                                <div class="col-md-4">
                                                    <label>URL / Link</label>
                                                    <input type="text" class="form-control" name="link"
                                                        value="{{ $support->link }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Status</label>
                                                    <select class="form-control" name="action">
                                                        <option>---Select One---</option>
                                                        <option value="Pending" {{ $support->action == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="Inprogress" {{ $support->action == 'Inprogress' ? 'selected' : '' }}>Inprogress</option>
                                                        <option value="Solved" {{ $support->action == 'Solved' ? 'selected' : '' }}>Solved</option>
                                                        <option value="Closed" {{ $support->action == 'Closed' ? 'selected' : '' }}>Closed</option>
                                                        <option value="Cancelled" {{ $support->action == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                    </select>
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
    {{-- @include('backend.pages.support-center.create') --}}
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
