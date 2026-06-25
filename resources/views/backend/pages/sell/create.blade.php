<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header bg-success">
                <h4 class="modal-title">
                    <i class="fa fa-plus"></i> Sell Posting (Product)
                </h4>

                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="{{ route('admin.product_sell.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr class="bg-info">
                                        <th>Medicine Name</th>
                                        <th>QTY</th>
                                        <th>Price</th>
                                        <th>Percentage(%)</th>
                                        <th>Discount Amount</th>
                                        <th>Total Price</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody id="diagnosis">
                                    <tr>
                                        <td>
                                            <select class="form-control select2" name="product_id[]">
                                                <option value="">---Select One---</option>

                                                @foreach ($all_products as $product)
                                                    <option value="{{ $product->id }}">
                                                        {{ $product->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <td>
                                            <input type="number" name="qty[]" class="form-control qty" placeholder="QTY">
                                        </td>

                                        <td>
                                            <input type="number" name="price[]" class="form-control price" placeholder="Price">
                                        </td>

                                        <td>
                                            <select name="percentage[]" class="form-control percentage">
                                                <option value="0" selected>0%</option>
                                                <option value="5">5%</option>
                                                <option value="10">10%</option>
                                            </select>
                                        </td>

                                        <td>
                                            <input type="text" name="discount[]" class="form-control discount" placeholder="Discount" readonly>
                                        </td>

                                        <td>
                                            <input type="text" name="t_price[]" class="form-control t_price" placeholder="Total Price" readonly>
                                        </td>


                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-secondary DiaAddBtn">+</button>
                                                <button type="button" class="btn btn-sm btn-dark DiaRemoveBtn">-</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="1" class="text-right">Total</th>

                                        <!-- QTY TOTAL -->
                                        <th>
                                            <input type="text" id="total_qty" class="form-control" readonly>
                                        </th>

                                        <th></th>

                                        <!-- EMPTY % COLUMN -->
                                        <th></th>

                                        <!-- DISCOUNT TOTAL -->
                                        <th>
                                            <input type="text" id="total_discount" class="form-control" readonly>
                                        </th>

                                        <!-- GRAND TOTAL -->
                                        <th>
                                            <input type="text" id="grand_total" class="form-control font-weight-bold" readonly>
                                        </th>

                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <div class="form-group mt-3">
                        <label for="note">Note</label>
                        <textarea
                            id="mytextarea"
                            class="form-control textarea"
                            rows="6"
                            name="note"
                            placeholder="Write note here">{{ old('note') }}</textarea>

                        @if ($errors->has('note'))
                            <div class="invalid-feedback d-block mt-2">
                                Note is required.
                            </div>
                        @endif
                    </div>

                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
        $(document).ready(function () {

            $(document).on('input', '.qty, .price, .percentage', function () {

                let row = $(this).closest('tr');

                let qty = parseFloat(row.find('.qty').val()) || 0;
                let price = parseFloat(row.find('.price').val()) || 0;
                let percentage = parseFloat(row.find('.percentage').val()) || 0;

                let discountAmount = (price * percentage) / 100;
                let finalPrice = price - discountAmount;
                let total = finalPrice * qty;

                // Row wise
                row.find('.discount').val((discountAmount * qty).toFixed(2));
                row.find('.t_price').val(total.toFixed(2));

                calculateSummary();
            });

            function calculateSummary() {

                let totalQty = 0;
                let totalDiscount = 0;
                let grandTotal = 0;

                $('#diagnosis tr').each(function () {

                    let qty = parseFloat($(this).find('.qty').val()) || 0;
                    let price = parseFloat($(this).find('.price').val()) || 0;
                    let percentage = parseFloat($(this).find('.percentage').val()) || 0;

                    let discountAmount = (price * percentage) / 100;
                    let finalPrice = price - discountAmount;

                    totalQty += qty;
                    totalDiscount += (discountAmount * qty);
                    grandTotal += (finalPrice * qty);
                });

                $('#total_qty').val(totalQty);
                $('#total_discount').val(totalDiscount.toFixed(2));
                $('#grand_total').val(grandTotal.toFixed(2));
            }

        });
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('percentage')) {
                let value = parseFloat(e.target.value) || 0;

                if (value < 0) e.target.value = 0;
                if (value > 10) e.target.value = 10;
            }
        });

</script>
