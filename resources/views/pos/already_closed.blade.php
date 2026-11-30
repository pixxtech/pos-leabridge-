@extends('admin.app')
@section('title', 'Already Closed')

@section('navbar')
 @include('components.admin-nav')
@endsection


@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">POS Closed</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col">


                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">POS Register already</h4>
                              <p class="text-center pt-5 pb-5 mt-5 mb-5 alert-info" style='font-size:24px;'>
                                POS Register already closed for today ({{date('d M, Y', strtotime('today'))}}).
                                <br>
                                Day Sheet is generated.
                              </p>

                                <div class="text-center">
                                    <a class="btn btn-info pt-3 pb-3 pr-5 pl-5" href="{{route('reports.final.daysheet')}}?daysheet={{$daysheet_id}}" style="font-size:20px">
                                        <span class="fa fa-chart-area  mb-2" style="font-size:80px"></span><br>
                                        Open Daysheet
                                    </a>  
                                </div>
                              
                              
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection



@section('extra-scripts')
<script>
$(document).ready(function(){
    daysheetCalculate();
});
$('.cash-notes').keyup(function(){
    daysheetCalculate();
});
</script>
@endsection
