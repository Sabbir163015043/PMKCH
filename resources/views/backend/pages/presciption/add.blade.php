<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header bg-success">
          <h4 class="modal-title"><i class="fas fa-briefcase-medical"></i> New Presciption </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form class="row" action="{{ route('admin.presciption.store') }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <div class="form-group row">

                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="blood_group"> Blood Group</label>
                        <input type="text" class="form-control" id="blood_group" name="blood_group" placeholder="Enter Blood Group">
                        @if ($errors->has('blood_group'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Blood Group is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="bp">B/P</label>
                        <input type="text" class="form-control" id="bp" name="bp" placeholder="Enter BP">
                        @if ($errors->has('bp'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                              bp is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="fm">F/M</label>
                        <input type="text" class="form-control" id="fm" name="fm" placeholder="Enter FM">
                        @if ($errors->has('fm'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                              fm is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="pulse"> Pulse</label>
                        <input type="text" class="form-control" id="pulse" name="pulse" placeholder="Enter Pulse">
                        @if ($errors->has('pulse'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                pulse is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="height">Height</label>
                        <input type="text" class="form-control" id="height" name="height" placeholder="Enter Height">
                        @if ($errors->has('height'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Height is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="weight"> Weight</label>
                        <input type="text" class="form-control" id="weight" name="weight" placeholder="Enter Weight">
                        @if ($errors->has('weight'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Weight is erquired.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- new section add --}}
                <div class="form-group row">

                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="dm">DM</label>
                        <select class="form-control" id="dm" name="dm">
                            <option value="">Select DM</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>

                        @if ($errors->has('dm'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                DM is required.
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="htn">HTN</label>
                        <select class="form-control" id="htn" name="htn">
                            <option value="">Select HTN</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>

                        @if ($errors->has('htn'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                HTN is required.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="kd">kidney Disease</label>
                        <input type="text" class="form-control" id="kd" name="kd" placeholder="Enter kidney Disease">
                        @if ($errors->has('kd'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                              kidney Disease is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="cvd"> CVD</label>
                        <input type="text" class="form-control" id="cvd" name="cvd" placeholder="Enter CVD">
                        @if ($errors->has('cvd'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                cvd is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="nc">Neurological Conditions</label>
                        <input type="text" class="form-control" id="nc" name="nc" placeholder="Enter Neurological Conditions">
                        @if ($errors->has('nc'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Neurological Conditions is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <label for="imd"> Immunity Disorders</label>
                        <input type="text" class="form-control" id="imd" name="imd" placeholder="Enter Immunity Disorders">
                        @if ($errors->has('imd'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Immunity Disorders is erquired.
                            </div>
                        @endif
                    </div>
                </div>

                 <div class="form-group col-lg-6 col-md-12 col-12">
                    <label for="member_id">Member Name & Card No.</label>
                    <select class="form-control select2" name="member_id" style="width: 100%;">
                        <option selected="selected">---Select One---</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}">{{ $member ->name }} - {{ $member ->card_number }} </option>
                        @endforeach
                    </select>
                </div>
                 <div class="form-group col-lg-3 col-md-6 col-6">
                    <label for="type">Treatment Type</label>
                    <select class="form-control select2" name="type" style="width: 100%;">
                        <option selected="selected">---Select One---</option>
                         <option value="Tele Medicine"> Tele Medicine </option>
                         <option value="Field Treatment">Field Treatment </option>
                    </select>
                </div>
                 <div class="form-group col-lg-3 col-md-6 col-6">
                    <label for="type">Next Visit Date/Time</label>
                    <select class="form-control"
                        name="next_weak_option"
                        onchange="toggleNextVisit(this)">
                        <option value="">Select Next Visit</option>
                        <option value="7 Days">7 Days</option>
                        <option value="14 Days">14 Days</option>
                        <option value="30 Days">30 Days</option>
                        <option value="Other">Other</option>
                    </select>

                    <input type="text"
                        name="next_weak"
                        class="form-control mt-1 next-visit-input"
                        placeholder="Enter Next Visit"
                        style="display:none;">

                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-primary">
                                <th width="400" style="color:#fff;" >Medicine Name</th>
                                <th style="color:#fff;" width="150"  >Time</th>
                                <th width="80" style="color:#fff;" >Days</th>
                                <th style="color:#fff;" >Comments</th>
                                <th width="160" class="text-center" style="color:#fff;">Add / Remove</th>
                            </tr>
                        </thead>
                        <tbody id="diagnosis">
                            <tr>
                                <td>
                                    <select class="form-control select2" name="product_id[]" style="width: 100%;">
                                        <option selected="selected">---Select One---</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">{{ $product ->name }}</option>
                                        @endforeach
                                    </select>
                                </td>

                                <td style="width:120px; min-width:120px;">
                                    <select class="form-control" name="time_option[]" onchange="toggleCustom(this)">
                                        <option value="">Select Time</option>
                                        <option value="1+1+1">1+1+1</option>
                                        <option value="1+0+1">1+0+1</option>
                                        <option value="1+1+0">1+1+0</option>
                                        <option value="other">Other</option>
                                    </select>

                                    <input type="text" name="time[]" class="form-control mt-1 custom-input"
                                        placeholder="Enter Time" style="display:none;">
                                </td>

                                <td>
                                    <select class="form-control days-column" name="days_option[]" onchange="toggleCustom(this)">
                                        <option value="">Select Days</option>
                                        <option value="7 Days">7 Days</option>
                                        <option value="14 Days">14 Days</option>
                                        <option value="30 Days">30 Days</option>
                                        <option value="other">Other</option>
                                    </select>

                                    <input type="text" name="days[]" class="form-control mt-1 custom-input"
                                        placeholder="Enter Days" style="display:none;">
                                </td>

                                <td>
                                    <select class="form-control days-column" name="comment_option[]" onchange="toggleCustom(this)">
                                        <option value="">Select Note</option>
                                        <option value="Before Eat">Before Eat</option>
                                        <option value="After Eat">After Eat</option>
                                        <option value="other">Other</option>
                                    </select>

                                    <input type="text" name="comments[]" class="form-control mt-1 custom-input"
                                        placeholder="Enter Note" style="display:none;">
                                </td>
                                <td class="text-center">
                                    <div class="btn btn-group">
                                    <button type="button" class="btn btn-sm btn-primary DiaAddBtn">+</button>
                                    <button type="button" class="btn btn-sm btn-danger DiaRemoveBtn">-</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>



                 <div class="form-group col-lg-6 col-md-12 col-12">
                    <label for="test">Investigation Advice</label>
                    <textarea id="textarea" class="textarea" rows="10" name="test" placeholder="Place some text here"></textarea>
                    @if ($errors->has('test'))
                        <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                            Investigation Advice is erquired.
                        </div>
                    @endif
                </div>
                 <div class="form-group col-lg-6 col-md-12 col-12">
                    <label for="cc">C/C  — Chief Complaints</label>
                    <textarea id="mytextarea" class="textarea" rows="10" name="cc" placeholder="Place some text here"></textarea>
                    @if ($errors->has('cc'))
                        <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                            Chief Complaints is erquired.
                        </div>
                    @endif
                </div>
                 <div class="form-group col-lg-12 col-md-12 col-12">
                    <label for="advice">Advice / Follow-up Instructions</label>
                    <textarea id="mytextarea" class="textarea" rows="10" name="advice" placeholder="Place some text here"></textarea>
                    @if ($errors->has('advice'))
                        <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                            Advice / Follow-up Instructions is erquired.
                        </div>
                    @endif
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

  <script>

    function toggleCustom(select) {
        let input = select.parentNode.querySelector('.custom-input');

        if (select.value === 'other') {
            input.style.display = 'block';
            input.value = '';
        } else {
            input.style.display = 'none';
            input.value = select.value;
        }
    }

    function toggleNextVisit(select) {

        let input = select.parentNode.querySelector('.next-visit-input');

        if (select.value === 'Other') {

            input.style.display = 'block';
            input.value = '';

        } else {

            input.style.display = 'none';
            input.value = select.value;
        }
    }
</script>

