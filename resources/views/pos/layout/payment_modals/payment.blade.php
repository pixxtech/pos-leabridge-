<div id="add-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">Finalize Sale</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-10 pc">
                        <div class="row">
                            <div class="col-md-6 mt-1">
                                <label>Received Amount *</label>
                                <input type="text" name="paying_amount" class="form-control numkey" required step="any">
                            </div>
                            <div class="col-md-6 mt-1">
                                <label>Bill Amount *</label>
                                <br>
                                <span class="paid_amount"></span>
                                <input type="hidden" name="paid_amount" class="form-control numkey" step="any">
                            </div>
                            <div class="col-md-6 mt-1">
                                <label>Change : </label>
                                <p id="change" class="ml-2">0.00</p>
                            </div>
                            <div class="col-md-6 mt-1">
                                <input type="hidden" name="paid_by_id" value="Cash">
                                <label>Paid By</label>
                                <select name="paid_by_id_select" class="form-control selectpicker">
                                    <option value="Cash">Cash</option>
                                    <option value="Card:Master">Master Card</option>
                                    <option value="Card:Visa">Visa Card</option>
                                    <option value="Card:Amex">Amex Card</option>
                                    <option value="Card:Other">Other Card</option>
                                    <option value="Paypal">Paypal</option>
                                    <option value="Workshop">Workshop</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label>Sale Note</label>
                                <textarea rows="3" class="form-control" name="sale_note[]"></textarea>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button id="submit-btn" type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                    <div class="col-md-2 qc" data-initial="1">
                        <h4><strong>Quick Cash</strong></h4>
                        <button class="btn btn-block btn-primary qc-btn sound-btn" data-amount="5" type="button">5</button>
                        <button class="btn btn-block btn-primary qc-btn sound-btn" data-amount="10" type="button">10</button>
                        <button class="btn btn-block btn-primary qc-btn sound-btn" data-amount="20" type="button">20</button>
                        <button class="btn btn-block btn-primary qc-btn sound-btn" data-amount="50" type="button">50</button>
                        <button class="btn btn-block btn-danger qc-btn sound-btn" data-amount="0" type="button">Clear</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
