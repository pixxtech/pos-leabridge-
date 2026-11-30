<div id="split-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">Finalize Sale</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-12 mt-1">
                                <label>Grand Total: <span class="grand-total"></span></label>
                            </div>
                            <div class="part-ex-input col-12 mt-1 mb-2">
                                <label>Part Ex id:</label>
                                <input type="text" class="form-control" id="part_ex_id" name="part_ex_id" value="0">
                            </div>
                            <div class="col-12">
                                <input type="hidden" id="total-splits" value="2">
                                <table class="table table-bordered split-table" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Received Amount *</th>
                                            <th>Paid By *</th>
                                            <th>Comments</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class='part-ex-input'>
                                            <td><input type="text" name="split_paying_amount[]" class="form-control split_paying_amount numkey" required step="any"  value="0" min="0"></td>
                                            <td>
                                                <input type="hidden"  value="Cash" id='split_1'>
                                                <select class="form-control selectpicker split_by_id" data-id='1' name='split_paid_by[]'>
                                                    <option value="Part-ex" selected>Part Ex</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="split_comments[]" >
                                            </td>
                                        </tr>

                                        <tr class='split-payments'>
                                            <td><input type="text" name="split_paying_amount[]" class="form-control split_paying_amount numkey" required step="any"  value="0" min="0"></td>
                                            <td>
                                                <input type="hidden"  value="Cash" id='split_1'>
                                                <select class="form-control selectpicker split_by_id" data-id='1' name='split_paid_by[]'>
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
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="split_comments[]" >
                                            </td>
                                        </tr>
                                        <tr class='split-copy split-payments'>
                                            <td><input type="text" name="split_paying_amount[]" class="form-control  split_paying_amount numkey" required step="any" value="0" min="0"></td>
                                            <td>
                                                <input type="hidden"  value="Cash" id='split_2'>
                                                <select class="form-control selectpicker split_by_id" data-id='2' name='split_paid_by[]'>
                                                    <option value="Cash">Cash</option>
                                                    <option value="Card:Master">Master Card</option>
                                                    <option value="Card:Visa">Visa Card</option>
                                                    <option value="Card:Amex">Amex Card</option>
                                                    <option value="Card:Other">Other Card</option>
                                                    <option value="Paypal">Paypal</option>
                                                    <option value="Deposit">Bank</option>
                                                    <option value="CycleScheme">Cycle Scheme</option>
                                                    <option value="Workshop">Workshop</option>                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="split_comments[]" >
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <button class="btn btn-info add-splits">Add Payment Method</button>
                            </div>
                            <div class="col-md-6 mt-1">
                                <label>Receiving Amount *</label>
                                <input type="text" name="paying_amount" class="form-control numkey" step="any">
                            </div>
                            <div class="col-md-6 mt-1">
                                <label>Bill Amount *</label>
                                <br>
                                <span class="paid_amount"></span>
                                <input type="hidden" name="paid_amount" class="form-control numkey" step="any">
                            </div>
                            <div class="col-md-6 mt-1">
                                <label>Change : </label>
                                <p class="split-change" class="ml-2">0.00</p>
                            </div>
                            <div class="col-md-6 mt-1">
                                <label>Paid By</label>

                            </div>
                            <div class="form-group col-md-12 mt-3">
                                <div class="card-element form-control">
                                </div>
                                <div class="card-errors" role="alert"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label>Sale Note</label>
                                <textarea rows="3" class="form-control" name="sale_note[]"></textarea>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button id="submit-btns" type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
