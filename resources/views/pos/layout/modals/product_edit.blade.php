<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal_header" class="modal-title"></h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="text" name="edit_qty" class="form-control numkey">
                    </div>
                    <div class="form-group">
                        <label>Unit Price</label>
                        <input type="text" name="edit_unit_price" class="form-control numkey" step="any">
                        <input type="hidden" name="row_no">
                    </div>
                    <div class="form-group">
                        <label>Unit Discount</label>
                        <input type="text" name="edit_discount" class="form-control numkey">
                    </div>

                    <div class="form-group">
                        <label>Product Name</label>
                        <textarea name="edit_poduct_sale_note" class="form-control"></textarea>
                    </div>

                    {{-- <div class="form-group">
                        <label>Tax Rate</label>
                        <select name="edit_tax_rate" class="form-control selectpicker">
                            <option value="0">No Tax</option>
                        </select>
                    </div> --}}
                    <button type="button" name="update_btn" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>