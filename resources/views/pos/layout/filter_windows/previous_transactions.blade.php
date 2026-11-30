<div id="previous_transactions" class="previous-transactions mt-3">
    <div class="row ml-2 mr-2 px-2">
        <div class="col-7">All Transactions</div>
        <div class="col-5 text-right">
            <span class="btn btn-default btn-sm close-filter">
            <i class="dripicons-cross"></i>
            </span>
        </div>
    </div>
    <div class="row ml-2 mr-2 mt-3">
        <div class="col-sm-6 col-md-3 mb-2">
            <label for="cash_id">Date From</label>
            <input type="date" class="prevoius_date form-control" placeholder="Enter Date for searching" value="{{date('Y-m-d', strtotime('-30 days'))}}">
        </div>

        <div class="col-sm-6 col-md-3 mb-2">
            <label for="cash_id">Date Till</label>
            <input type="date" class="prevoius_date_end form-control" placeholder="Enter Date for searching" value="{{date('Y-m-d', strtotime('today'))}}">
        </div>

        <div class="col-sm-6 col-md-3 mb-2">
            <label for="cash_id">Sale/Service</label>
            <select class="previous_type form-control">
                <option value="all">All</option>
                <option value="sales">Sales</option>
                <option value="Services">Services</option>
            </select>
        </div>

        <div class="col-sm-6 col-md-3 mb-2">
            <label for="cash_id">Status</label>
            <select class="previous_status form-control">
                <option value="all">All</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        <div class="col-12 mb-4 mt-4">
            <span class="btn btn-block btn-dark load-previous">Load Transactions</span>
        </div>
    </div>
    <div class="row ml-2 mr-2">
        <div class="col-12 mb-2 mt-3">
            <h4>Transactions</h4>
            <table class="table table-bordered previous-transaction-table">
                <thead>
                    <tr>
                        <th style="max-width:10px;">#</th>
                        <th style="min-width:200px;max-width:250px;">Date</th>
                        <th>Ref #</th>
                        <th>Status</th>
                        <th>Services Details</th>
                        <th style="max-width:250px;">Payment Method</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>


        </div>



    </div>
</div>