@extends('backend.layouts.master')

@section('title')
    Zone/Branch - Dashboard
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection

@section('back-content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Zone/Branch</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item active">All Zone/Branch</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="row">

            {{-- LEFT SIDE --}}
            <div class="col-lg-8">

                <div class="card card-success">

                    <div class="card-header">
                        <h3 class="card-title">All Zone/Branch</h3>
                    </div>

                    <div class="card-body">

                        <table id="category" class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th width="5%">#SL</th>
                                    <th width="20%">Zone Name</th>
                                    <th width="20%">Branch Name</th>
                                    <th width="20%">Branch Code</th>
                                    <th width="15%">Status</th>
                                    <th width="20%">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($branches as $key => $branche)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        {{-- Parent Zone --}}
                                        <td>

                                            @php
                                                $parent = DB::table('zone__branches')
                                                            ->where('id', $branche->parent_zone)
                                                            ->first();
                                            @endphp

                                            @if($parent)
                                                {{ $parent->branch_name }}
                                            @else
                                                <span class="text-danger">
                                                    No Parent Zone
                                                </span>
                                            @endif

                                        </td>

                                        {{-- Branch Name --}}
                                        <td>{{ $branche->branch_name }}</td>

                                        {{-- Branch Code --}}
                                        <td>{{ $branche->branch_code ?? 'No Branch Code' }} </td>

                                        {{-- Status --}}
                                        <td>

                                            @if($branche->status == 1)
                                                <span class="badge badge-success">
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    Deactive
                                                </span>
                                            @endif

                                        </td>

                                        {{-- Action --}}
                                        <td>

                                            <a href=""
                                               class="btn btn-success btn-sm"
                                               data-toggle="modal"
                                               data-target="#edit_{{ $branche->id }}">

                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a onclick="return confirm('Are you sure?')"
                                               href="{{ route('admin.zone.delete',$branche->id) }}"
                                               class="btn btn-danger btn-sm">

                                                <i class="fas fa-trash-alt"></i>
                                            </a>

                                        </td>

                                    </tr>

                                    {{-- EDIT MODAL --}}
                                    <div class="modal fade"
                                         id="edit_{{ $branche->id }}"
                                         tabindex="-1">

                                        <div class="modal-dialog">

                                            <form action="{{ route('admin.zone.update',$branche->id) }}"
                                                  method="POST">

                                                @csrf

                                                <div class="modal-content">

                                                    <div class="modal-header">

                                                        <h5 class="modal-title">
                                                            Edit :
                                                            {{ $branche->branch_name }}
                                                        </h5>

                                                        <button type="button"
                                                                class="close"
                                                                data-dismiss="modal">

                                                            <span>&times;</span>
                                                        </button>

                                                    </div>

                                                    <div class="modal-body">

                                                        {{-- Parent Zone --}}
                                                        <div class="form-group">

                                                            <label>Parent Zone</label>

                                                            <select class="form-control select2"
                                                                    name="parent_zone">

                                                                <option value="">
                                                                    --- Select One ---
                                                                </option>

                                                                @foreach ($branches->where('parent_zone', null) as $parent_zone)

                                                                    <option value="{{ $parent_zone->id }}"
                                                                        {{ $branche->parent_zone == $parent_zone->id ? 'selected' : '' }}>

                                                                        {{ $parent_zone->branch_name }}

                                                                    </option>

                                                                @endforeach

                                                            </select>

                                                        </div>

                                                        {{-- Branch Name --}}
                                                        <div class="form-group">

                                                            <label>Branch Name</label>

                                                            <input type="text"
                                                                   class="form-control"
                                                                   name="branch_name"
                                                                   value="{{ $branche->branch_name }}"
                                                                   required>

                                                        </div>

                                                        {{-- Branch Code --}}
                                                        <div class="form-group">
                                                            <label for="branch_code">Branch Code</label>
                                                            <input type="text" class="form-control" id="branch_code" name="branch_code" value="{{ $branche->branch_code }}" placeholder="Enter Branch Code">

                                                        </div>

                                                        {{-- Status --}}
                                                        <div class="form-group">

                                                            <label>Status</label>

                                                            <div>

                                                                <input type="radio"
                                                                       name="status"
                                                                       value="1"
                                                                       {{ $branche->status == 1 ? 'checked' : '' }}>

                                                                Active

                                                            </div>

                                                            <div>

                                                                <input type="radio"
                                                                       name="status"
                                                                       value="0"
                                                                       {{ $branche->status == 0 ? 'checked' : '' }}>

                                                                Deactive

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="button"
                                                                class="btn btn-secondary"
                                                                data-dismiss="modal">

                                                            Close
                                                        </button>

                                                        <button type="submit"
                                                                class="btn btn-success">

                                                            Update
                                                        </button>

                                                    </div>

                                                </div>

                                            </form>

                                        </div>

                                    </div>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            {{-- RIGHT SIDE --}}
            <div class="col-lg-4">

                <form action="{{ route('admin.zone.store') }}"
                      method="POST">

                    @csrf

                    <div class="card card-primary">

                        <div class="card-header">
                            <h3 class="card-title">
                                New Zone/Branch
                            </h3>
                        </div>

                        <div class="card-body">

                            {{-- Parent Zone --}}
                            <div class="form-group">

                                <label>Parent Zone</label>

                                <select class="form-control select2"
                                        name="parent_zone">

                                    <option value="">
                                        --- Select One ---
                                    </option>

                                   @foreach ($branches->where('parent_zone', null) as $branche)

                                        <option value="{{ $branche->id }}">
                                            {{ $branche->branch_name }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            {{-- Branch Name --}}
                            <div class="form-group">

                                <label>Branch/Zone Name</label>

                                <input type="text"
                                       class="form-control"
                                       name="branch_name"
                                       placeholder="Enter Name"
                                       required>

                            </div>
                            {{-- Branch Code --}}
                            <div class="form-group">
                                <label for="branch_code">Branch Code</label>
                                <input type="text" class="form-control" id="branch_code" name="branch_code" placeholder="Enter Branch Code">

                            </div>

                            {{-- Status --}}
                            <div class="form-group">

                                <label>Status</label>

                                <div>
                                    <input type="radio"
                                           name="status"
                                           value="1"
                                           checked>

                                    Active
                                </div>

                                <div>
                                    <input type="radio"
                                           name="status"
                                           value="0">

                                    Deactive
                                </div>

                            </div>

                        </div>

                        <div class="card-footer">

                            <button type="submit"
                                    class="btn btn-success">

                                Submit
                            </button>

                        </div>

                    </div>

                </form>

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

<script src="{{ asset('backend/plugins/select2/js/select2.full.min.js') }}"></script>

<script>

    $(function () {

        $("#category").DataTable({
            responsive: true,
            autoWidth: false,
        });

        $('.select2').select2();

    });

</script>

@endsection
