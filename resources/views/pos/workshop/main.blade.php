@extends('pos.layout.app')
@section('title', 'Workshop')

@section('topbar')
    @include('pos.layout.topbar', ['active'=>'workshop'])
@endsection

@section('content')
        <div class="pos-page">
            <div id="content" class="animate-bottom">
                <section class="forms pos-section">
                    <div class="container-fluid">
                        <audio id="mysoundclip1" preload="auto">
                            <source src="/assets/pos/beep/beep-timber.mp3"></source>
                        </audio>
                        <audio id="mysoundclip2" preload="auto">
                            <source src="/assets/pos/beep/beep-07.mp3"></source>
                        </audio>
                        
                        
                        <input type="hidden" id="warehouse_id" name="warehouse_id" value="{{$warehouse}}">

                            <!-- Main Row Starts-->
                            <div class="row">
                                <!-- Left POS Area -->
                                <div class="col-sm-8 col-md-10">
                                    <div class="card" id="main-working-area">
                                        <div class="card-header">
                                            <h3>Pending Jobs {{base64_encode('1')}}</h3>
                                        </div>
                                        <div class="card-body" style="padding-bottom: 0">
                                            <style>
                                                .pending-jobs-table{
                                                    text-transform:capitalize;   
                                                }
                                                .pending-jobs-table thead th, .pending-jobs-table thead td,.pending-jobs-table tbody th, .pending-jobs-table tbody td{
                                                    padding-top:5px!important;
                                                    padding-right:5px!important;
                                                    padding-bottom:5px!important;
                                                    padding-left:5px!important;
                                                }
                                            </style>
                                            <table id="datatable" class="pending-jobs-table table table-bordered table-md">
                                                <thead class="bg-dark text-white">
                                                    <tr>
                                                        <th class="align-middle text-center" style="width:30px;max-width:30px;">Ref #</th>
                                                        <th class="align-middle text-center" style="width:120px;max-width:120px;">Bike Make</th>
                                                        <th class="align-middle text-center">Bike Model</th>
                                                        <th class="align-middle text-center">Bike Colour</th>
                                                        <th class="align-middle text-center">Description</th>
                                                        <th class="align-middle text-center">Total Bill</th>
                                                        <th class="align-middle text-center">Total Paid</th>
                                                        <th class="align-middle text-center">Due Date</th>
                                                        <th class="align-middle text-center"  style="width:175px;max-width:175px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {{-- @foreach($pending_jobs AS $j)
                                                        <tr>
                                                            <td>{{$j->job_id}}</td>
                                                            <td>{{$j->bike_make}}</td>
                                                            <td>{{$j->bike_model}}</td>
                                                            <td>{{$j->bike_colour}}</td>
                                                            <td>{{$j->description}}</td>
                                                            <td>{{$j->total_bill}}</td>
                                                            <td>{{$j->total_paid}}</td>
                                                            <td>{{date('d/m/Y h:i A', strtotime($j->due_date))}}</td>
                                                            <td>
                                                                <button class="btn btn-info view-job" data-job="{{$j->job_id}}" title="View Job"><i class="fa fa-eye"></i></button>
                                                                <button class="btn btn-success complete-job" data-job="{{$j->job_id}}" title="Complete Job"><i class="fa fa-check"></i></button>
                                                                <button class="btn btn-danger delete-job" data-job="{{$j->job_id}}" title="Delete Job"><i class="fa fa-trash"></i></button>
                                                            </td>
                                                        </tr>
                                                    @endforeach --}} 
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Left POS Area Ends -->
                                <!-- Right POS Area Starts -->
                                <div class="col-sm-4 col-md-2">
                                  
                                    <!-- Filter Windows Starts -->
                                    <div class="filter-window">
                                        @include('pos.layout.filter_windows.workshop')
                                    </div>
                                    <!-- Filter Windows Ends -->
                                    <div class="row">
                                        <div class="col-12 mt-3 mb-2">
                                            <h3>Workshop Functions</h3>
                                        </div>
                                        <div class="col-12">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-success" id="service-filter">Book a Job</button>
                                        </div>
                                        
                                        <div class="col-12">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#refunds">Refunds</button>
                                        </div>
                                        <div class="col-12 mt-0">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" id="cash-purchase-filter">Cash Purchase</button>
                                        </div>

                                        <div class="col-12">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info employee-wages-btn" data-toggle="modal" data-target="#employee-wages">Wages</button>
                                        </div>
                                        <div class="col-12">
                                            <button type="button" class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#camBarcode"><i class="dripicons-camera"></i> Barcode Cam</button>
                                        </div>
                                        <div class="col-12">
                                            <button type="button" class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#recentTransaction"><i class="dripicons-clock"></i> Recent transaction</button>
                                        </div>
                                        <div class="col-6 mt-0">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" id="previous-transaction-filter">Old Sales/Services</button>
                                        </div>

                                        <div class="col-12 mt-3 text-center">
                                            <a class="btn btn-warning mb-2 btn-block" href="/admin/"><i class="dripicons-user mt-2" style="font-size:30px"></i></a>
                                            <a class="btn btn-danger mb-2 btn-block" href="/admin/logout"><i class="dripicons-power mt-2" style="font-size:30px"></i></a>
                                        </div>

                                    </div>

                                    <!-- product edit modal starts-->
                                   

                                    <!-- add customer modal starts -->
                                    @include('pos.layout.modals.add_customer')
                                    
                                    <!-- Cam Barcode modal Starts -->
                                    @include('pos.layout.modals.barcode_cam')
                                    

                                </div>
                                <!-- Right POS Area Ends -->
                            </div>
                            <!-- Main Row Ends-->

                    </div>
                </section>
            </div>
        </div>
@endsection


@section('extra-scripts')
<script src="/assets/pos/js/pos-workshop-functions.js"></script>
<script type="text/javascript">
    
    $(document).ready(function() {
        get_services({{$warehouse}});
        load_pending_jobs();
    });
</script>

@endsection