<div id="employee-wages" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal_header" class="modal-title">Today's Wages/Subs/Salary/Advance</h5>
                <input type='hidden' id='is_already_paid_wages' value="0">
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">

                    <form id="employee_wages_form" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-bordered employee-wages-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Employee Name</th>
                                            <th>Amount Paid</th>
                                            <th>Bonus</th>
                                            <th>Attendance</th>
                                            <th>Time In</th>
                                            <th>Time Out</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>

                            </div>
                            <div class="col-sm-4 col-md-2">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save all above</button>
                                </div>
                            </div>
                        </div>
                    </form>
            </div>
        </div>
    </div>
</div>