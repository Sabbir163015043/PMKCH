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
        .days-column {
            width: 180px;
        }

        .comments-column {
            width: 140px;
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
            <div class="card-header">
              <div class="row">
                  <div class="col-10"><h3 class="card-title">All Presciption</h3></div>
                  <div class="col-2">
                    <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#modal-lg" style=" margin-left: -38px;"><i class="fas fa-briefcase-medical"></i> Add Presciption</button>
                  </div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <tr>
                            <th width="5%">#SL</th>
                            <th width="20%">Paitent Name</th>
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
    @include('backend.pages.presciption.add')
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

        html += `<td>
            <select class="form-control" name="time_option[]" onchange="toggleCustom(this)">
                <option value="">Select Time</option>
                <option value="1+1+1">1+1+1</option>
                <option value="1+0+1">1+0+1</option>
                <option value="1+1+0">1+1+0</option>
                <option value="other">Other</option>
            </select>

            <input type="text" name="time[]" class="form-control mt-1 custom-input"
                placeholder="Enter Time" style="display:none;">
        </td>`;

        html += `<td>
            <select class="form-control" name="days_option[]" onchange="toggleCustom(this)">
                <option value="">Select Days</option>
                <option value="7">7 Days</option>
                <option value="14">14 Days</option>
                <option value="30">30 Days</option>
                <option value="other">Other</option>
            </select>

            <input type="text" name="days[]" class="form-control mt-1 custom-input"
                placeholder="Enter Days" style="display:none;">
        </td>`;

        html += `<td>
            <select class="form-control" name="comment_option[]" onchange="toggleCustom(this)">
                <option value="">Select Note</option>
                <option value="Before Eat">Before Eat</option>
                <option value="After Eat">After Eat</option>
                <option value="other">Other</option>
            </select>

            <input type="text" name="comments[]" class="form-control mt-1 custom-input"
                placeholder="Enter Note" style="display:none;">
        </td>`;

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
@endsection
