<div id="refunds" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal_header" class="modal-title">Refunds</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>(Scan or enter) Inovice # / Reference # </label>
                    <input type="text" id="refund_reference" class="form-control" value="">
                </div>
                <div class="form-group">
                    <label>Amount</label>
                    <input type="text" id="refund_amount" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label>Refund Type</label>
                    <select id="refund_status" class="form-control">
                        <option value="Cash Refund">Cash Refund</option>
                        <option value="Card Refund">Card Refund</option>
                    </select>
                </div>
                <span id="save_refund" class="btn btn-primary">Save</span>

                <ul id="refund_order_details"></ul>
            </div>
        </div>
    </div>
</div>