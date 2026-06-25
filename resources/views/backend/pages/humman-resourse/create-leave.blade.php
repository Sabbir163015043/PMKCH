<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-success">
          <h4 class="modal-title"><i class="fas fa-cash-register"></i> New Application</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form class="row" action="{{ route('admin.leave.store') }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="date"> Date</label>
                    <input type="datetime-local" class="form-control" name="date" value="{{ date('Y-m-d\TH:i') }}" readonly>
                </div>
                <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="number">Mobile Number</label>
                    <input type="number" class="form-control"  value="{{ auth()->user()->phone }}"  placeholder="Enter phone Number" readonly>
                </div>
                <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="number"> Days</label>
                    <input type="number" class="form-control" name="days" placeholder="Enter Leave Days">
                </div>
                <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="date"> Start Date </label>
                    <input type="date" class="form-control" name="start" placeholder="Enter Start Days">
                </div>
                <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="date">End Date</label>
                    <input type="date" class="form-control" name="end" placeholder="Enter End Days">
                </div>
                <div class="form-group col-lg-4 col-md-4 col-12">
                    <label for="exampleInputFile">FILE(Pdf,Word)</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input upload" id="file" name="file" type="file" accept=".pdf,.doc,.docx" required onchange="readURL(this);">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text" id="">Upload</span>
                      </div>
                    </div>
                </div>

                <div class="form-group col-lg-12 col-md-12 col-12">
                    <label for="text"> Application Title</label>
                    <input type="text" class="form-control" name="title" placeholder="Enter Application Title">
                </div>

                <div class="form-group col-lg-12 col-md-12 col-12">
                    <label for="details">Details</label>
                    <textarea id="mytextarea" class="textarea" rows="10" name="details" placeholder="Place some text here"></textarea>
                    @if ($errors->has('details'))
                        <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                            Details is erquired.
                        </div>
                    @endif
                </div>
        </div>
            <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Generate</button>
            </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
