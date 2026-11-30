@extends('admin.app')
@section('title', 'Open Register')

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
                        <h4 class="mb-0">Open Register</h4>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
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
                </div>
            </div>
            <div class='row'>
                <div class="col-sm-6">
                    <form action="{{route('pos.open.register')}}">
                        <input type="hidden" name="warehouse" value="{{$warehouse}}">
                        <input type="hidden" name="biller_id" value="{{$biller_id}}">
                        <div class="row">
                            <div class="col-12">
                                <table class="opening-register mt-3 table table-bordered border-dark table-sm nowrap">
                                    <thead>
                                        <tr>
                                            <th colspan="3" class="text-center bg-success pt-2 pb-2 text-white">Till Opening Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="bg-primary text-white">
                                            <th>Pound Notes</th>
                                            <th>Units</th>
                                            <th>Total</th>
                                        </tr>
                                        <tr>
                                            <td>{{$settings->currency}}1 x</td>
                                            <td>
                                                <input type="text" min="0" class="cash-notes form-control" value="{{$last_closing_amount}}" data-amount="1">
                                            </td>
                                            <td>{{$settings->currency}}<span class="note-1">0</span></td>
                                        </tr>
                                        <tr>
                                            <td>{{$settings->currency}}2 x</td>
                                            <td>
                                                <input type="text" min="0" class="cash-notes form-control" value="0" data-amount="2">
                                            </td>
                                            <td>{{$settings->currency}}<span class="note-2">0</span></td>
                                        </tr>
                                        <tr>
                                            <td>{{$settings->currency}}5 x</td>
                                            <td>
                                                <input type="text" min="0" class="cash-notes form-control" value="0" data-amount="5">
                                            </td>
                                            <td>{{$settings->currency}}<span class="note-5">0</span></td>
                                        </tr>
                                        <tr>
                                            <td>{{$settings->currency}}10 x</td>
                                            <td>
                                                <input type="text" min="0" class="cash-notes form-control" value="0" data-amount="10">
                                            </td>
                                            <td>{{$settings->currency}}<span class="note-10">0</span></td>
                                        </tr>
                                        <tr>
                                            <td>{{$settings->currency}}20 x</td>
                                            <td>
                                                <input type="text" min="0" class="cash-notes form-control" value="0" data-amount="20">
                                            </td>
                                            <td>{{$settings->currency}}<span class="note-20">0</span></td>
                                        </tr>
                                        <tr>
                                            <td>{{$settings->currency}}50 x</td>
                                            <td>
                                                <input type="text" min="0" class="cash-notes form-control" value="0" data-amount="50">
                                            </td>
                                            <td>{{$settings->currency}}<span class="note-50">0</span></td>
                                        </tr>

                                        <tr class="bg-dark text-white">
                                            <th class="text-center">Total Cash</th>
                                            <td></td>
                                            <td>{{$settings->currency}}<span class="cash-total">0</span>
                                                <input type="hidden" id="cash-total" name="opening_amount" value="">
                                                <input type="hidden" name="previous_closing_amount" value="{{$last_closing_amount}}">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-sm-12">
                                <button class="btn btn-success">Open POS</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body text-center">
                            <h4>
                                <span class="text-danger mb-3">Opening Balance Should be</span>
                            </h4>
                            <h2>
                                {{$settings->currency.$last_closing_amount}}
                            </h2>
                            <h4 class="mt-3">
                                You can count the till if there is any difference. Write the available amount.
                            </h4>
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
