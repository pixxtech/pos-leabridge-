@extends('admin.app')

@section('title', 'Edit Daysheet')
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
                            <h4 class="mb-0">Edit Daysheet</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Edit Daysheet</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach ( $errors->all() as $i )
                            <li> {{$i}}</li>
                        @endforeach
                    </div>
                @endif
                @if(session()->has('error'))
                    <div class="alert alert-danger">
                        {{session('error')}}
                    </div>
                @endif
                @if(session()->has('success'))
                    <div class="alert alert-success">
                        {{session('success')}}
                    </div>
                @endif


                <div class="row">
                    <div class="col-xl-12" @if (empty($load_report)) style='min-height:100vh;'@endif>
                        <div class="card">
                            <div class="card-body">
                                <h5>Edit</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="{{route('edit.daysheet', $daysheet->daysheet_id)}}" method="post">
                                                @csrf
                                                <input type="hidden" class="form-control" id="adjustment_amount" name="adjustment_amount" value="{{$daysheet->adjustment_amount}}">
                                                <div class="row">
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Cash in Hand (Cash Sales)</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="cash_in_hand" name="cash_in_hand" value="{{$daysheet->cash_in_hand}}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Opening Amount</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="opening_amount" name="opening_amount" value="{{$daysheet->opening_amount}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Total Available Cash</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="cash_total" name="cash_total" value="{{$daysheet->cash_total}}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Today's Cash: <span id="today_cash_text" class="text-danger">{{$daysheet->today_cash}}</span></label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="today_cash" name="today_cash" value="{{$daysheet->today_cash}}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Envelope Amount</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="cash_in_envelope" name="cash_in_envelope" value="{{$daysheet->cash_in_envelope}}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Closing Amount: <span id="closing_amount_text" class="text-danger">{{$daysheet->closing_amount}}</span></label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="closing_amount" name="closing_amount" value="{{$daysheet->closing_amount}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <button class="btn btn-primary form-control mt-4" type="submit">Save</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <!-- container-fluid -->
        </div>
    </div>
@endsection



@section('extra-scripts')

<script>
    $(document).ready(function(){

    });

    $('#opening_amount').keyup(function(){
        var cash_in_hand = parseFloat($('#cash_in_hand').val());
        var opening_amount = parseFloat($('#opening_amount').val());
        var total_cash = (cash_in_hand + opening_amount);
        $('#cash_total').val(total_cash);
        calculate_edit_sheet()
    });

    $('#cash_total').keyup(function(){
        calculate_edit_sheet()
    });

    $('#cash_in_envelope').keyup(function(){
        var total_cash = parseFloat($('#cash_total').val());
        var envelop = parseFloat($('#cash_in_envelope').val());

        $('#closing_amount').val((total_cash-envelop));
        $('#closing_amount_text').text((total_cash-envelop));
    });

    function calculate_edit_sheet(){
        var total_cash = parseFloat($('#cash_total').val());
        var envelop = parseFloat($('#cash_in_envelope').val());
        //var cash_in_hand = parseFloat($('#cash_in_hand').val());
        var opening_amount = parseFloat($('#opening_amount').val());
        var should_total_cash = (cash_in_hand + opening_amount);
        $('#adjustment_amount').val((total_cash - opening_amount) - envelop);
        $('#today_cash').val((total_cash - opening_amount));
        $('#today_cash_text').text((total_cash - opening_amount));

        $('#cash_in_envelope').val((total_cash - opening_amount));
        $('#closing_amount').val(opening_amount);
        $('#closing_amount_text').text(opening_amount);

    }
</script>
@endsection
