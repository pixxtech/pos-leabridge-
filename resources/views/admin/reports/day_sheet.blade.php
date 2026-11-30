<?php

use App\Models\PosOrderAccount;

?>
@extends('admin.app')
@section('title', 'Daysheet - '. $warehouse->warehouse_name .' - '. $date)


@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600;1,700;1,800&display=swap" rel="stylesheet">
<style>
body{
    background:transparent;
    font-size:12pt;
    font-family: 'Montserrat', sans-serif;
    font-weight: 400;
}
.table-bordered{
    border: 1px solid #000!important;
}
.bg-dark{
    color:#fff;
}
footer{
    display:none;
}
td{
    text-align:center;
}
th{
    font-weight:700!important;
    padding-left: 10px!important;
    padding-right: 10px!important;
}

</style>
<h2 class="pt-2 pb-2 mb-3 text-center" style="background:#eee;font-weight:bold;">{{$warehouse->warehouse_name}}</h2>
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

@php
    $total_today_cash = ($cash_sale - $cash_withdraw - $cash_refund - $cash_purchase - $total_wages) + $register_details['opening_amount'];
    if($total_today_cash >= $register_details['opening_amount']){
        $today_envelope = ($cash_sale - $cash_withdraw - $cash_refund - $cash_purchase - $total_wages);
        $remaining_in_till = $register_details['opening_amount'];
    }else{
        $today_envelope = 0;
        $remaining_in_till = $total_today_cash;
    }

@endphp
<form method="post" action="{{route('reports.daysheet.save')}}">
    @csrf
    <input type="hidden" name="date" value="{{$date}}">
    <input type="hidden" id="cash-in-hand" name="cash_in_hand" value="{{($cash_sale - $cash_withdraw - $cash_refund - $cash_purchase - $total_wages)}}">
    <input type="hidden" id="opening-amount" name="opening_amount" value="{{$register_details['opening_amount']}}">
    <input type="hidden" id="today-cash" name="today_cash" value="0">
    <input type="hidden" id="cash-total" name="cash_total" value="0">
    <input type="hidden" id="adjustment_amount" name="adjustment_amount" value="0">
    <input type="hidden" id="closing_amount" name="closing_amount" value="0">
    <input type="hidden" name="wages" value="{{$total_wages}}">
    <input type="hidden" name="service_sale" value="{{$services}}">
    <input type="hidden" name="cash_refund" value="{{$cash_refund}}">
    <input type="hidden" name="card_refund" value="{{$card_refund}}">
    <input type="hidden" name="total_sale" value="{{$total_sale}}">
    <input type="hidden" name="paypal_sale" value="{{$paypal}}">
    <input type="hidden" name="workshop_sale" value="{{$workshop}}">
    <input type="hidden" name="card_sale" value="{{$card_sale}}">
    <input type="hidden" name="cycle_scheme" value="0">
    <input type="hidden" name="credit_notes" value="0">
    <input type="hidden" name="repair_voucher" value="0">
    <input type="hidden" name="bank_transfer" value="{{$deposit}}">
    <input type="hidden" name="part_ex" value="{{$part_ex}}">
    <input type="hidden" name="cash_purchase" value="{{$cash_purchase}}">
    <input type="hidden" name="card_purchase" value="{{$card_purchase}}">
    <input type="hidden" name="cash_sale" value="{{$cash_sale}}">
    <input type="hidden" name="warehouse_id" value="{{$warehouse->id}}">


    <div class="container-fluid">
        <div class="row">
            <div class='col-5'>
                <table class="table table-bordered table-sm nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th colspan="6" class='text-center bg-success pt-2 pb-2 text-white'> Daysheet</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th colspan="3" class='text-center'>{{date('d M, Y', strtotime($date))}}</th>
                            <th colspan="3" class='text-center'>{{date('l', strtotime($date))}}</th>
                        </tr>
                        <tr>
                            <th colspan="3">TS</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($total_sale, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Bank Transfer</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($deposit, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">C4 Refund</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($cash_refund, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">C3 Refund</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($card_refund, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Part Ex</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($part_ex, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Paypal</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($paypal, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Workshop</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($workshop, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Cycle Scheme</th>
                            <td colspan="3"></td>
                        </tr>
                        <tr class="bg-dark">
                            <th colspan="3">Net Sales</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($total_sale - $paypal - $card_refund - $card_purchase - $deposit - $part_ex - $cash_refund, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">C3</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($card_sale, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">C4</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($cash_sale, 2)}}</td>
                        </tr>
                        <tr class="bg-dark">
                            <th colspan="3">Env Amt</th>
                            <td colspan="3">
                                {{$settings->currency}}{{number_format($cash_sale - $cash_withdraw - $cash_refund - $cash_purchase - $total_wages, 2)}}

                            </td>
                        </tr>
                        <tr>
                            <th colspan="3">Less/Excess</th>
                            <td colspan="3"></td>
                        </tr>
                        <tr>
                            <th colspan="3">C4 Purchases & Other Exp</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($cash_withdraw + $cash_refund + $card_refund + $cash_purchase + $card_purchase, 2)}}</td>
                        </tr>
                        <tr class="bg-dark">
                            <!--<th colspan="3">Total Wages</th>-->
                            <!--<td colspan="3">{{$settings->currency}}{{number_format($total_wages, 2)}}</td>-->
                        </tr>
                        <tr>
                            <th colspan="6" class="text-center bg-success pt-2 pb-2 text-white">Sales Break Down</th>
                        </tr>
                        <tr class="bg-primary text-white">
                            <th colspan="3"></th>
                            <td colspan="1">Amount</td>
                            <td colspan="2">Notes</td>
                        </tr>
                        <tr>
                            <th colspan="3">Services</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($services, 2)}}</td>
                            <td colspan="2" rowspan="7">
                                <textarea name="sales_note" class="form-control" style="height:290px;resize:none;"></textarea>
                            </td>
                        </tr>
                        <tr>
                            <th colspan="3">Parts New</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($new_parts, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Parts SH</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($old_parts, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Cycle New</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($new_bike + $new_bike_deposit + $combine_bike_deposit + $deposits, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Cycle SH</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($old_bike + $old_bike_deposit, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Accessories New</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($new_accessories, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Accessories SH</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($old_accessories, 2)}}</td>
                        </tr>
                        {{-- <tr>
                            <th colspan="3">Gear New</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($new_gear, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">Gear SH</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($old_gear, 2)}}</td>
                        </tr> --}}
                        <tr class="bg-dark">
                            <th colspan="3">TS</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($total_sale, 2)}}</td>
                        </tr>
                        {{-- <tr class="bg-warning">
                            <th colspan="3">Difference Sale</th>
                            <td colspan="3"></td>
                        </tr> --}}
                        <tr class="bg-primary text-white">
                            <td colspan="3">1</td>
                            <td>New</td>
                            <td>SH</td>
                            <td>Notes</td>
                        </tr>
                        <tr>
                            <th colspan="3">Bike CP</th>
                            <td></td>
                            <td></td>
                            <td rowspan="5">

                            </td>
                        </tr>
                        <tr>
                            <th colspan="3">Bikes Sold</th>
                            <td>{{$total_new_bikes_sold}}</td>
                            <td>{{$total_old_bikes_sold}}</td>

                        </tr>
                        <tr>
                            <th colspan="3">Bikes Deposits</th>
                            <td>{{$total_new_bike_deposit}}</td>
                            <td>{{$total_old_bike_deposit}}</td>

                        </tr>
                        <tr>
                            <th colspan="3">Bikes Produced</th>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <th colspan="3">Production Cost</th>
                            <td></td>
                            <td></td>

                        </tr>
                        <tr>
                            <th colspan="3">Bikes Services</th>
                            <td></td>
                            <td></td>

                        </tr>
                        {{-- <tr class="bg-success text-white">
                            <th colspan="3" class='pt-2 pb-2'>Emp. Name</th>
                            <td class='pt-2 pb-2'>Wages</td>
                            <td class='pt-2 pb-2'>Time In</td>
                            <td class='pt-2 pb-2'>Time Out</td>
                        </tr> --}}

                        {{-- Employess Wages Foreach --}}
                        {{-- @if (!empty($employee_wages))
                            @foreach ($employee_wages as $ew)
                                <tr>
                                    <th colspan="3">{{$ew['first_name']}} {{$ew['last_name']}}</th>
                                    <td>{{$settings->currency}}{{number_format($ew['wages']['amount'], 2)}}</td>
                                    @if($ew['attendance_type_id'] == '1')

                                    <td>{{($ew['arrival_time']) ? date('H:i A', strtotime($ew['arrival_time'])) : "---"}}</td>

                                    <td>{{($ew['departure_time']) ? date('H:i A', strtotime($ew['departure_time'])) : "---"}}</td>
                                    @elseif($ew['attendance_type_id'] == '3')
                                    <td colspan='2'>Absent</td>
                                    @else
                                    <td>---</td>
                                    <td>---</td>
                                    @endif
                                </tr>
                            @endforeach
                        @endif --}}
                        {{-- @if (!empty($rem_employee_wages))
                            <tr class="bg-info text-white">
                                <th colspan="6" class='pt-2 pb-2'>Wages Not Paid From Till</th>
                            </tr>
                            @foreach ($rem_employee_wages as $ew)
                                @if($ew['amount'] > 0)
                                    <tr>
                                        <th colspan="3">{{$ew['first_name']}} {{$ew['last_name']}}</th>
                                        <td>{{$settings->currency}}{{number_format($ew['amount'], 2)}}</td>
                                        <td colspan="2">{{$ew['notes']}}</td>
                                    </tr>
                                @endif
                            @endforeach
                        @endif --}}
{{--
                            <tr>
                                <th colspan="3">&ensp;</th>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr> --}}


                        {{-- Employess Wages Foreach --}}

                        {{-- <tr class="bg-dark">
                            <th colspan="3">Total Wages</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($total_wages + $rem_employee_wages_total, 2)}}</td>
                        </tr> --}}

                    </tbody>
                </table>
            </div>
            <div class='col-7'>
                <table class="table table-bordered table-sm nowrap" style="width: 100%;">
                    <thead>
                        <tr class="bg-primary text-white">
                            <th>No.</th>
                            <th>Bikes</th>
                            <th>Sale Price</th>
                            <th>New/SH</th>
                            <th>Quantity</th>
                            <th>Deposits Full <br> Pay/Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp

                        @foreach ($new_bikes_sold as $b)
                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td>{{(!empty($b['product_sale_note'])) ? $b['product_sale_note'] : $b['bike_name']}}</td>
                                <td>{{$settings->currency}}{{$b['net_unit_price']}}</td>
                                <td>N</td>
                                <td>{{$b['quantity']}}</td>
                                <td>
                                    Full Pay: {{$settings->currency}}{{$b['sub_total']}}
                                    @php
                                        if($b['amount_split']){
                                            $splits = PosOrderAccount::split_transaction_by_order_id($b['order_id']);
                                            foreach($splits as $s){
                                                echo "<br><b>" . $s['entry_type'] . ":</b> " . $s['amount'] . " ".$s['entry_comments'];
                                            }
                                        }
                                    @endphp
                                </td>
                            </tr>
                        @endforeach

                        @foreach ($old_bikes_sold as $b)
                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td>{{(!empty($b['product_sale_note'])) ? $b['product_sale_note'] : $b['bike_name']}}</td>
                                <td>{{$settings->currency}}{{$b['net_unit_price']}}</td>
                                <td>SH</td>
                                <td>{{$b['quantity']}}</td>
                                <td>
                                    Full Pay: {{$settings->currency}}{{$b['sub_total']}}
                                    @php
                                        if($b['amount_split']){
                                            $splits = PosOrderAccount::split_transaction_by_order_id($b['order_id']);
                                            foreach($splits as $s){
                                                echo "<br><b>" . $s['entry_type'] . ":</b> " . $s['amount'] . " ".$s['entry_comments'];
                                            }
                                        }
                                    @endphp
                                </td>
                            </tr>
                        @endforeach

                        @foreach ($deposit_products as $p)
                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td>{{$p['item_title']}}</td>
                                <td>{{$settings->currency}}{{$p['unit_price']}}</td>
                                <td>
                                    @if($p['product_condition'] == '1')
                                        N
                                    @else
                                        SH
                                    @endif
                                </td>
                                <td>{{$p['quantity']}}</td>
                                <td>
                                    Order #: {{$p['order_id']}} - Deposit: {{$settings->currency}}{{$p['deposit_amount']}}
                                </td>
                            </tr>
                        @endforeach


                        @foreach ($partial_orders as $par)
                            @foreach ($par['new_bikes'] as $nb)
                                <tr>
                                    <td>
                                        @php
                                            echo $i;
                                            $i++;
                                        @endphp
                                    </td>
                                    <td>{{$nb['product_sale_note']}}</td>
                                    <td>{{$settings->currency}}{{$nb['net_unit_price']}}</td>
                                    <td>N</td>
                                    <td>{{$nb['quantity']}}</td>
                                    <td>
                                        Order #: {{$par['id']}} - Deposit: {{$settings->currency}}{{$par['new_bike_deposit'] + $par['old_bike_deposit'] + $par['combine_deposit']}}
                                    </td>
                                </tr>
                            @endforeach
                            @foreach ($par['old_bikes'] as $ob)
                                <tr>
                                    <td>
                                        @php
                                            echo $i;
                                            $i++;
                                        @endphp
                                    </td>
                                    <td>{{$ob['product_sale_note']}}</td>
                                    <td>{{$settings->currency}}{{$ob['net_unit_price']}}</td>
                                    <td>SH</td>
                                    <td>{{$ob['quantity']}}</td>
                                    <td>
                                        Order #: {{$par['id']}} - Deposit: {{$settings->currency}}{{$par['new_bike_deposit'] + $par['old_bike_deposit'] + $par['combine_deposit']}}
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach




                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr class="bg-dark text-center">
                                <td colspan="5" class="text-right">Total</td>
                                <td>{{$settings->currency}}{{number_format($new_bike + $old_bike + $new_bike_deposit + $old_bike_deposit + $combine_bike_deposit + $deposits, 2)}}</td>
                            </tr>
                    </tbody>
                </table>

                <table class="mt-3 table table-bordered table-sm nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th colspan="5" class="text-center bg-success pt-2 pb-2 text-white">Other C4 Outflow(D)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-primary text-white">
                            <th>No.</th>
                            <th>Detail/Name</th>
                            <th>Amount</th>
                            <th>Notes</th>
                        </tr>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($cash_refund_details as $cash)
                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td>{{$cash['is_general_title']}}</td>
                                <td>{{$settings->currency}}{{$cash['net_unit_price']}}</td>
                                <td>{{(!empty($cash['product_sale_note'])) ? $cash['product_sale_note'] : ''}}</td>
                            </tr>
                        @endforeach
                        @foreach ($card_refund_details as $card)
                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td>{{$card['is_general_title']}} <br> <strong>C3 Refunded</strong></td>
                                <td>{{$settings->currency}}{{$card['net_unit_price']}}</td>
                                <td>{{(!empty($card['product_sale_note'])) ? $card['product_sale_note'] : ''}}</td>
                            </tr>
                        @endforeach
                        @foreach ($cash_withdraw_details as $withdraw)
                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td>{{$withdraw['is_general_title']}}</td>
                                <td>{{$settings->currency}}{{$withdraw['net_unit_price']}}</td>
                                <td>{{(!empty($withdraw['product_sale_note'])) ? $withdraw['product_sale_note'] : ''}}</td>
                            </tr>
                        @endforeach

                        @foreach ($cash_purchase_details as $cp)
                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td>{{$cp['title']}}</td>
                                <td>
                                <strong>{{$cp['entry_type']}}: </strong>
                                {{$settings->currency.$cp['cash_purchase_amount']}}</td>
                                <td>{{$cp['sale_note']}}</td>
                            </tr>
                        @endforeach

                            <tr>
                                <td>
                                    @php
                                        echo $i;
                                        $i++;
                                    @endphp
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr class="bg-dark text-center">
                                <td colspan="2">Total</td>
                                <td colspan="1">{{$settings->currency}}{{number_format($cash_withdraw + $card_refund + $cash_refund + $cash_purchase + $card_purchase, 2)}}</td>
                                <td></td>
                            </tr>
                    </tbody>
                </table>
                <div class="mt-3">
                    <div class="card">
                        <div class="card-body">
                            <h4>Amounts should be as follows</h4>
                            <h4>Total Available C4: {{$settings->currency.$total_today_cash}}</h4>
                            <h4>Env Amt: {{$settings->currency.$today_envelope}}</h4>
                            <h4>Closing Till Balance: {{$settings->currency.$remaining_in_till}}</h4>
                            <strong>You can count the till for any difference.</strong>
                        </div>
                    </div>
                </div>
                <table class="mt-3 table table-bordered table-sm nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th colspan="3" class="text-center bg-success pt-2 pb-2 text-white">Till Closing Amount</th>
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
                                <input type="text" min="0" class="cash-notes form-control" value="{{$total_today_cash}}" data-amount="1">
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

                        <tr class="bg-dark">
                            <th class="text-center">Total C4</th>
                            <td></td>
                            <td>{{$settings->currency}}<span class="cash-total">0</span></td>
                        </tr>
                        <tr class="bg-info text-white">
                            <th class="text-center">Opening Amount</th>
                            <td></td>
                            <td>
                                {{$settings->currency}}<span class="">{{$register_details['opening_amount']}}</span>

                            </td>
                        </tr>

                        <tr class="bg-warning">
                            <th class="text-center">Today's Available C4</th>
                            <td></td>
                            <td>
                                {{$settings->currency}}<span class="today-cash">0</span>

                            </td>
                        </tr>

                        <tr class="bg-danger text-white">
                            <th class="pt-2 pb-2 text-center">Difference/Adjustment

                            </th>
                            <td>
                                <span class="adjustment_amount_text"></span>
                            </td>
                            <td>

                                {{$settings->currency}}<span class="adjustment_amount">0</span>
                            </td>
                        </tr>
                        <tr class="">
                            <th class="text-center">Env Amt</th>
                            <td>
                                <input type="text" class="form-control" id="cash_in_envelope" name="cash_in_envelope" value="{{$today_envelope}}">
                            </td>
                            <td>
                                {{$settings->currency}}<span class="cash_in_envelope">0</span>
                            </td>
                        </tr>
                        <tr class="">
                            <th class="text-center">Remaining Balance in Till</th>
                            <td>

                            </td>
                            <td>
                                {{$settings->currency}}<span class="closing_amount">0</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="mb-2">
                    <label class='text-bold'>General Note</label>
                    <textarea name="general_note" class="form-control" style="height:160px;resize:none;"></textarea>
                </div>
                <div class="text-center mb-5">
                    <a class="btn btn-info pt-3 pb-3 pr-5 pl-5" href="{{route('pos')}}" style="font-size:20px">
                        <span class="fas fa-store mb-2" style="font-size:80px"></span><br>
                        Go to POS
                    </a>
                    <button type="submit" class="btn btn-warning pt-3 pb-3 pr-5 pl-5" style="font-size:20px">
                        <span class="fa fa-save mb-2" style="font-size:80px"></span><br>
                        Save Daysheet
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection



@section('extra-scripts')
<script>
    $(document).ready(function(){
        daysheetCalculate();
    });
    $('.cash-notes, #cash_in_envelope').keyup(function(){
        daysheetCalculate();
    });


</script>
@endsection
