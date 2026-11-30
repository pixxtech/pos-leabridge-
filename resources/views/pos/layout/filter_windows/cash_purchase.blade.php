<div id="cash_purchase_form" class="cash-puchases mt-3">
    <div class="row ml-2 mr-2 px-2">
        <div class="col-7">Cash Purchase</div>
        <div class="col-5 text-right">
            <span class="btn btn-default btn-sm close-filter">
            <i class="dripicons-cross"></i>
            </span>
        </div>
    </div>
    <div class="row ml-2 mr-2 mt-3">
        <input type="hidden" class="cash_id" value="">
        <input type="hidden" class="customer_id" value="">
        <input type="hidden" class="warehouse_id" value="">

        <div class="col-sm-6 col-md-4 mb-2">
            <label for="cash_id">Cash Purchase ID</label>
            <input type="text" class="cash_purchase_id form-control" placeholder="Write Cash Purchase ID and press Enter" value="">
        </div>

        <div class="col-sm-6 col-md-4 mb-2">
            <label for="cash_id">Cash Purchase Amount</label>
            <input type="text" class="cash_purchase_amount form-control" placeholder="Write Cash Purchase Amount" value="0" disabled>
        </div>

        <div class="col-12 mb-2 cash_purchase_payment_methods">
            <h4>Payment Method</h4>
            <div class="row repeatable cash_purchase_payments">
                <div class="col-sm-4 mb-2">
                    <label>Paid By</label>
                    <select class="form-control cash_purchase_payment_method">
                        <option value="Cash">Cash</option>
                        <option value="Card:Master">Master Card</option>
                        <option value="Card:Visa">Visa Card</option>
                        <option value="Card:Amex">Amex Card</option>
                        <option value="Card:Other">Other Card</option>
                        <option value="Paypal">Paypal</option>
                        <option value="Deposit">Bank</option>
                        <option value="CycleScheme">Cycle Scheme</option>
                        <option value="Workshop">Workshop</option>
                    </select>
                </div>
                <div class="col-sm-4 mb-2">
                    <label for="">Amount</label>
                    <input type="text" class="cash_purchase_payment_amount form-control" placeholder="Payment Amount" value="0">
                </div>
                <div class="col-sm-3 mb-2">
                    <label for="">Notes</label>
                    <input type="text" class="cash_purchase_payment_notes form-control" placeholder="Notes" value="">
                </div>
                <div class="col-sm-1">
                    <span class="fa fa-times mt-4 text-danger delete_cash_purchase_payment_method" style="font-size:30px;"></span>
                </div>
            </div>
        </div>
        <div class="col-12 mb-2">
            <span class="btn btn-info add-cash-purchase-payment-methods">Add More Methods</span>
        </div>

        <div class="col-12 mb-4 mt-4">
            <span id="save_cash_purchase" class="btn btn-block btn-dark save-cash-purchase">Save</span>
        </div>
        <div class="col-12 mb-2 mt-3">
            <h4>Cash Purchase Details</h4>
            <table class="table table-bordered cash-purchase-details">
                <thead>
                    <tr>
                        <td><strong>Customer Name</strong></td>
                        <td class="customer_name"></td>
                        <td><strong>Phone #</strong></td>
                        <td class="customer_phone"></td>
                    </tr>
                    <tr>
                        <td><strong>Cash Purchase Desc</strong></td>
                        <td colspan="3" class="cash_purchase_description"></td>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>


        </div>



    </div>
</div>
