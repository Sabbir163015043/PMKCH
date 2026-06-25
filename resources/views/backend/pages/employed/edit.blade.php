@extends('backend.layouts.master')

@section('title')
Edit Employee - Dashboard
@endsection

@section('css')

<style>

.modal-content{
    border-radius:15px;
}

.card{
    border-radius:12px;
}

.form-control{
    height:45px;
    border-radius:8px;
}

textarea.form-control{
    height:auto !important;
}

.profile-image-preview{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:10px;
    border:2px solid #ddd;
    margin-top:10px;
}

</style>

@endsection


@section('back-content')

<section class="content pt-3">

    <div class="container-fluid">

        <div class="card shadow-sm border-0">

            {{-- Header --}}
            <div class="card-header bg-primary">

                <h4 class="card-title text-white mb-0">

                    <i class="fas fa-user-edit mr-2"></i>
                    Edit Employee

                </h4>

            </div>

            {{-- Form Start --}}
            <form action="{{ route('admin.employe.update',$employee->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <div class="card-body">

                    {{-- Employee Information --}}
                    <div class="card border-0 shadow-sm">

                        <div class="card-header bg-light">

                            <h5 class="mb-0">

                                <i class="fas fa-id-card text-primary"></i>
                                Employee Information

                            </h5>

                        </div>

                        <div class="card-body">

                            <div class="row">

                                {{-- Employee ID --}}
                                <div class="col-lg-3 mb-3">

                                    <label>
                                        Employee ID
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           name="employee_id"
                                           class="form-control"
                                           value="{{ $employee->employee_id }}"
                                           placeholder="EMP-001">

                                    @error('employee_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                {{-- Employee Name --}}
                                <div class="col-lg-3 mb-3">

                                    <label>
                                        Employee Name
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           value="{{ $employee->name }}"
                                           placeholder="Enter Employee Name">

                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                {{-- Phone --}}
                                <div class="col-lg-3 mb-3">

                                    <label>Phone Number</label>

                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           value="{{ $employee->phone }}"
                                           placeholder="01XXXXXXXXX">

                                    @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                {{-- Email --}}
                                <div class="col-lg-3 mb-3">

                                    <label>Email Address</label>

                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           value="{{ $employee->email }}"
                                           placeholder="example@gmail.com">

                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                {{-- NID --}}
                                <div class="col-lg-3 mb-3">

                                    <label>NID Number</label>

                                    <input type="text"
                                           name="nid"
                                           class="form-control"
                                           value="{{ $employee->nid }}"
                                           placeholder="National ID Number">

                                    @error('nid')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                {{-- Date of Birth --}}
                                <div class="col-lg-3 mb-3">

                                    <label>
                                        Date of Birth
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="date"
                                           name="dob"
                                           class="form-control"
                                           value="{{ $employee->dob }}"
                                           max="{{ \Carbon\Carbon::now()->subYears(18)->format('Y-m-d') }}">

                                    @error('dob')
                                        <small class="text-danger d-block">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                                {{-- Joining Date --}}
                                <div class="col-lg-3 mb-3">

                                    <label>Joining Date</label>

                                    <input type="date"
                                           name="joining_date"
                                           class="form-control"
                                           value="{{ $employee->joining_date }}">

                                    @error('joining_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                {{-- Gender --}}
                                <div class="col-lg-3 mb-3">

                                    <label>Gender</label>

                                    <select class="form-control" name="gender">

                                        <option value="Male"
                                            {{ $employee->gender == 'Male' ? 'selected' : '' }}>
                                            Male
                                        </option>

                                        <option value="Female"
                                            {{ $employee->gender == 'Female' ? 'selected' : '' }}>
                                            Female
                                        </option>

                                    </select>

                                </div>

                                {{-- Address --}}
                                <div class="col-lg-6 mb-3">

                                    <label>Address</label>

                                    <textarea name="address"
                                              rows="3"
                                              class="form-control"
                                              placeholder="Employee Address">{{ $employee->address }}</textarea>

                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                {{-- Photo --}}
                                <div class="col-lg-3 mb-3">

                                    <label>Employee Photo</label>

                                    <input type="file"
                                           name="image"
                                           class="form-control">

                                    @if($employee->image)
                                        <img src="{{ URL::to($employee->image) }}"
                                             class="profile-image-preview">
                                    @endif

                                    @error('image')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                {{-- Status --}}
                                <div class="col-lg-3 mb-3">

                                    <label>Status</label>

                                    <select class="form-control" name="status">

                                        <option value="1"
                                            {{ $employee->status == 1 ? 'selected' : '' }}>
                                            Active
                                        </option>

                                        <option value="0"
                                            {{ $employee->status == 0 ? 'selected' : '' }}>
                                            Inactive
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Footer --}}
                <div class="card-footer bg-light text-right">

                    <a href="{{ route('admin.employe') }}"
                       class="btn btn-danger px-4">

                        <i class="fas fa-arrow-left"></i>
                        Back

                    </a>

                    <button type="submit"
                            class="btn btn-primary px-4">

                        <i class="fas fa-save"></i>
                        Update Employee

                    </button>

                </div>

            </form>
            {{-- Form End --}}

        </div>

    </div>

</section>

@endsection


@section('js')

@endsection
