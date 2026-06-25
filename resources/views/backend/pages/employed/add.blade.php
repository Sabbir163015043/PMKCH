<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-0 shadow-lg">

            {{-- Header --}}
            <div class="modal-header bg-primary">
                <h4 class="modal-title text-white">
                    <i class="fas fa-user-plus mr-2"></i>
                    Add New Employee
                </h4>

                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            {{-- Form Start --}}
            <form action="{{ route('admin.employe.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <div class="modal-body">

                    {{-- Employee Basic Information --}}
                    <div class="card border-0 shadow-sm">

                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-id-card text-primary"></i>
                                Employee Basic Information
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
                                        max="{{ \Carbon\Carbon::now()->subYears(18)->format('Y-m-d') }}"
                                        required>

                                    <small class="text-muted">
                                        Employee must be at least 18 years old.
                                    </small>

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
                                           class="form-control">

                                    @error('joining_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- gender --}}
                                <div class="col-lg-3 mb-3">
                                    <label>Gender</label>

                                    <select class="form-control" name="gender">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>


                                {{-- Address --}}
                                <div class="col-lg-5 mb-3">
                                    <label>Address</label>

                                    <textarea name="address"
                                              rows="3"
                                              class="form-control"
                                              placeholder="Employee Address"></textarea>

                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Photo --}}
                                <div class="col-lg-4 mb-3">
                                    <label>Employee Photo</label>

                                    <input type="file"
                                           name="image"
                                           class="form-control">

                                    @error('photo')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Status --}}
                                <div class="col-lg-3 mb-3">
                                    <label>Status</label>

                                    <select class="form-control" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="modal-footer bg-light">

                    <button type="button"
                            class="btn btn-danger px-4"
                            data-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Close
                    </button>

                    <button type="submit"
                            class="btn btn-primary px-4">
                        <i class="fas fa-save"></i>
                        Save Employee
                    </button>

                </div>

            </form>
            {{-- Form End --}}

        </div>
    </div>
</div>
