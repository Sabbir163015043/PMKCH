<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-success">
          <h4 class="modal-title"><i class="fas fa-user-plus"></i> New Member</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form class="row" action="{{ route('admin.member.store') }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
                @csrf
                <div class="form-group col-lg-6 col-md-6 col-6">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required placeholder="Enter Member Name">
                </div>

                <div class="form-group col-lg-6 col-md-6 col-6">
                    <label for="phone">Phone</label>
                    <input type="number" class="form-control" id="phone" name="phone" required placeholder="Phone number must be start  01/+8801/8801 ">
                </div>

                <div class="form-group col-lg-6 col-md-6 col-6">
                    <label for="card_number">Card Number</label>
                    <input type="number" class="form-control" id="card_number" name="card_number" required placeholder="Enter Member Ship Card Number">
                </div>

                <div class="form-group col-lg-6 col-md-6 col-6">
                    <label for="nid">NId</label>
                    <input type="number" class="form-control" id="nid" name="nid" required placeholder="Enter Nid">
                </div>

                <div class="form-group col-lg-4 col-md-6 col-6">
                    <label for="age">Age</label>
                    <input type="number" class="form-control" id="age" name="age" required placeholder="Enter Age">
                </div>
                <div class="form-group col-lg-4 col-md-6 col-6">
                        <label for="sex">Sex</label>
                        <select class="form-control select2" name="sex" style="width: 100%;">
                            <option value="">---Select One---</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Third Gender">Third Gender</option>
                        </select>
                    </div>

                    <div class="form-group col-lg-4 col-md-6 col-6">
                        <label for="marital_status">Marital Status</label>
                        <select class="form-control select2" name="marital_status" style="width: 100%;">
                            <option value="">---Select One---</option>
                            <option value="Married">Married</option>
                            <option value="Unmarried">Unmarried</option>
                            <option value="Divorced">Divorced</option>
                            <option value="Widower">Widower</option>
                            <option value="Widow">Widow</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="status_member">MFI Status</label>
                        <select class="form-control select2" name="status_member" style="width: 100%;">
                            <option value="">---Select One---</option>
                            <option value="MFI Member">MFI Member</option>
                            <option value="NOT MFI Member">NOT MFI Member</option>
                        </select>
                    </div>


                <div class="form-group col-lg-6 col-md-6 col-12">
                    <label for="exampleInputFile">Image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" required onchange="readURL(this);">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text" id="">Upload</span>
                      </div>
                    </div><br>
                    <div class="newEmployeeUploadImg"><img id="photo" src="#" /></div>
                </div>
                <div class="form-group col-lg-12 col-md-12 col-12">
                    <div class="col-lg-3 col-md-3 col-12">
                        <label for="name">Status</label>
                    </div>
                    <div class="col-lg-9 col-md-9 col-12">
                        <div>
                            <input class="" type="radio" name="status" id="exampleRadios211" value="1" checked>
                            <label class="" for="exampleRadios211">Active</label>
                        </div>
                        <div>
                            <input class="" type="radio" name="status" id="exampleRadios212" value="0">
                            <label class="" for="exampleRadios212">Non Active</label>
                        </div>
                    </div>
                </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
        </form>
      </div>
    </div
  </div>
