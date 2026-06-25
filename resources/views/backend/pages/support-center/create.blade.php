<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-success">
          <h4 class="modal-title"><i class="fas fa-sms"></i> New Issue</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form class="row" action="{{ route('admin.support.store') }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
                @csrf
                <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="date">Issue Date</label>
                    <input type="datetime-local" class="form-control" name="date" value="{{ date('Y-m-d\TH:i') }}" required>
                </div>
                <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="date">Contact Person</label>
                    <input type="text" class="form-control" id="person" name="person" value="{{ auth()->user()->username }}"  placeholder="Contact Person">
                </div>
                <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="date">Mobile Number</label>
                    <input type="number" class="form-control" id="mobile_number" name="mobile_number" value="{{ auth()->user()->phone }}"  placeholder="Enter phone Number">
                </div>

                 <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="user_id">Assigned By</label>
                    <select class="form-control select2" name="user_id" style="width: 100%;">
                        <option selected="selected">---Select One---</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                 <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="privacy">Privacy</label>
                    <select class="form-control select2" name="privacy" style="width: 100%;">
                        <option selected="selected">---Select One---</option>
                            <option value="Internal">Internal</option>
                            <option value="Externel">Externel</option>
                    </select>
                </div>
                 <div class="form-group col-lg-4 col-md-4 col-4">
                    <label for="priority">Priority</label>
                    <select class="form-control select2" name="priority" style="width: 100%;">
                        <option selected="selected">---Select One---</option>
                            <option value="Normal">Normal</option>
                            <option value="Low">Low</option>
                            <option value="Urgent">Urgent</option>
                    </select>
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


                <div class="form-group col-lg-6 col-md-6 col-12">
                    <label for="exampleInputFile">File</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input upload" id="file" name="file" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx" required onchange="readURL(this);">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text" id="">Upload</span>
                      </div>
                    </div>
                </div>


                <div class="form-group col-lg-6 col-md-6 col-6">
                    <label for="link">URL/Link</label>
                    <input type="text" class="form-control" id="link" name="link" placeholder="Enter URL Address">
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
