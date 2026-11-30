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
    font-weight: bold;

}
.table-bordered{
    border: 1px solid #000!important;
}
.{
    color:#fff;
}
footer{
    display:none;
}
table{
    page-break-inside:avoid;
}
td{
    text-align:center;
}
th{
    font-weight:700!important;
    padding-left: 10px!important;
    padding-right: 10px!important;
}

@media print{
    .no-print{
        display:none;
    }

    body{
        font-size:7pt;
        width:210mm;
    }
    .print.col{
        width:100%;
    }
}

.print{
    font-size:7pt;
}
.alert{
    display:none;
}
</style>
<div class="row">
<div class="print col">
<h2 class="pt-2 pb-2 mb-3 text-center" style="background:#eee;font-weight:bold;">{{$warehouse->warehouse_name}}</h2>
    <div id="main-content" class="container-fluid">
        <div class="row">
            <div class='col-5'>
                <table class="table table-bordered table-sm nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th colspan="6" class='text-center pt-2 pb-2'> Daysheet</th>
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
                        <tr class="">
                            <th colspan="3">Net Sales</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($total_sale - $paypal - $card_refund - $deposit - $part_ex - $cash_refund - $card_purchase, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">C3</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($card_sale, 2)}}</td>
                        </tr>
                        <tr>
                            <th colspan="3">C4</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($cash_sale, 2)}}</td>
                        </tr>
                        <tr class="">
                            <th colspan="3">Env Amt</th>
                            <td colspan="3">
                                {{$settings->currency}}{{$daysheet->cash_in_envelope}}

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
                        <tr class="">
                            <!--<th colspan="3">Total Wages</th>-->
                            <!--<td colspan="3">{{$settings->currency}}{{number_format($total_wages, 2)}}</td>-->
                        </tr>
                        </tbody>
                        </table>
                        <table class="table table-bordered table-sm nowrap" style="width: 100%;">
                        <tbody>
                        <tr>
                            <th colspan="6" class="text-center pt-2 pb-2 ">Sales Break Down</th>
                        </tr>
                        <tr class="">
                            <th colspan="3"></th>
                            <td colspan="1">Amount</td>
                        </tr>
                        <tr>
                            <th colspan="3">Services</th>
                            <td colspan="1">{{$settings->currency}}{{number_format($services, 2)}}</td>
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
                        <tr class="">
                            <th colspan="3">TS</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($total_sale, 2)}}</td>
                        </tr>
                        {{-- <tr class="">
                            <th colspan="3">Difference Sale</th>
                            <td colspan="3"></td>
                        </tr> --}}
                        </tbody>
                        </table>
                        <table class="table table-bordered table-sm nowrap" style="width: 100%;">
                        <tbody>

                        <tr class="">
                            <td colspan="3">1</td>
                            <td>New</td>
                            <td>SH</td>
                        </tr>
                        <tr>
                            <th colspan="3">Bike CP</th>
                            <td></td>
                            <td></td>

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
                        </tbody>
                        </table>

            </div>
            <div class='col-7'>
            {{-- <table class="table table-bordered table-sm nowrap" style="width: 100%;">
                        <tbody>
                        <tr class="">
                            <th colspan="3" class='pt-2 pb-2'>Emp. Name</th>
                            <td class='pt-2 pb-2'>Wages</td>
                            <td class='pt-2 pb-2'>Time In</td>
                            <td class='pt-2 pb-2'>Time Out</td>
                        </tr>

                        <!-- Employess Wages Foreach -->
                        @if (!empty($employee_wages))
                            @foreach ($employee_wages as $ew)
                                <tr>
                                    <th colspan="3">{{$ew['first_name']}} {{$ew['last_name']}}</th>
                                    <td>{{$settings->currency}}{{number_format($ew['wages']['amount'], 2)}}</td>
                                    @if($ew['attendance_type_id'] == '1')

                                    <td>{{($ew['arrival_time']) ? date('h:i A', strtotime($ew['arrival_time'])) : "---"}}</td>

                                    <td>{{($ew['departure_time']) ? date('h:i A', strtotime($ew['departure_time'])) : "---"}}</td>
                                    @elseif($ew['attendance_type_id'] == '3')
                                    <td colspan='2'>Absent</td>
                                    @else
                                    <td>---</td>
                                    <td>---</td>
                                    @endif
                                </tr>
                            @endforeach
                        @endif

                        <!-- @if (!empty($rem_employee_wages))
                            <tr class="">
                                <th colspan="6" class='pt-2 pb-2'>Wages Not Paid From Till</th>
                            </tr>
                            @foreach ($rem_employee_wages as $ew)
                                @if($ew->amount > 0)
                                    <tr>
                                        <th colspan="3">{{$ew->first_name}} {{$ew->last_name}}</th>
                                        <td>{{$settings->currency}}{{number_format($ew->amount, 2)}}</td>
                                        <td colspan="2">{{$ew->notes}}</td>
                                    </tr>
                                @endif
                            @endforeach
                        @endif -->

                            <tr>
                                <th colspan="3">&ensp;</th>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>


                        <!-- Employess Wages Foreach -->

                        <tr class="">
                            <th colspan="3">Total Wages</th>
                            <td colspan="3">{{$settings->currency}}{{number_format($total_wages + $rem_employee_wages_total, 2)}}</td>
                        </tr>

                    </tbody>
                </table> --}}
                <table class="table table-bordered table-sm nowrap" style="width: 100%;">
                    <thead>
                        <tr class="">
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
                                    <td>N</td>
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

                            <tr class=" text-center">
                                <td colspan="5" class="text-right">Total</td>
                                <td>{{$settings->currency}}{{number_format($new_bike + $old_bike + $new_bike_deposit + $old_bike_deposit + $combine_bike_deposit + $deposits, 2)}}</td>
                            </tr>
                    </tbody>
                </table>

                <table class="mt-3 table table-bordered table-sm nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th colspan="5" class="text-center pt-2 pb-2 ">Other C4 Outflow(D)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="">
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

                            <tr class=" text-center">
                                <td colspan="2">Total</td>
                                <td colspan="1">{{$settings->currency}}{{number_format($cash_withdraw + $card_refund + $cash_refund + $cash_purchase + $card_purchase, 2)}}</td>
                                <td></td>
                            </tr>
                    </tbody>
                </table>

                <table class="mt-3 table table-bordered table-sm nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th colspan="3" class="text-center pt-2 pb-2 ">Till Closing Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="">
                            <th class="text-center">Total C4</th>
                            <td>{{$settings->currency}}<span class="cash-total">{{$daysheet->cash_total}}</span></td>
                        </tr>
                        <tr class="">
                            <th class="text-center">Opening Amount</th>
                            <td>
                                {{$settings->currency}}<span class="">{{$daysheet->opening_amount}}</span>

                            </td>
                        </tr>

                        <tr class="">
                            <th class="text-center">Today's Available C4</th>
                            <td>
                                {{$settings->currency}}<span class="today-cash">{{$daysheet->today_cash}}</span>

                            </td>
                        </tr>

                        <tr class="">
                            <th class="pt-2 pb-2 text-center">Difference/Adjustment
                                @if((float) $daysheet->adjustment_amount < 0)
                                    (Extra Amount was in the till)
                                @elseif((float) $daysheet->adjustment_amount > 0))
                                    (Amount was missig from the till)
                                @endif


                            </th>

                            <td>
                                {{$settings->currency}}<span class="adjustment_amount">{{number_format($daysheet->adjustment_amount, 2)}}</span>
                            </td>
                        </tr>
                        <tr class="">
                            <th class="text-center">Env Amt</th>
                            <td>
                                {{$settings->currency}}<span class="cash_in_envelope">{{$daysheet->cash_in_envelope}}</span>
                            </td>
                        </tr>
                        <tr class="">
                            <th class="text-center">Remaining Balance in Till</th>
                            <td>
                                {{$settings->currency}}<span class="closing_amount">{{$register_details['closing_amount']}}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="mb-3">
                    @if(!empty($daysheet->sales_note))
                        <h4>Sales Note</h4>
                        <p class="mb-3">
                            {{$daysheet->sales_note}}
                        </p>
                    @endif
                    @if(!empty($daysheet->general_note))
                        <h4>General Note</h4>
                        <p class="mb-3">
                            {{$daysheet->general_note}}
                        </p>
                    @endif
                </div>





            </div>
        </div>
    </div>
</div>
<div class="col no-print">
    <div class="row mb-5 mt-3">
        <div class="col">
            <a class="btn btn-info pt-3 pb-3 pr-5 pl-5" href="{{route('admin.dashboard')}}" style="font-size:20px">
                <span class="fas fa-store mb-2" style="font-size:80px"></span><br>
                Go to Dashboard
            </a>
        </div>
        <div class="col">
            <button class="print_pdf btn btn-warning pt-3 pb-3 pr-5 pl-5" style="font-size:20px">
                <span class="fa fa-save mb-2" style="font-size:80px"></span><br>
                Print Daysheet
            </button>
        </div>
        @if($roles->is_admin)
        <div class="col">
            <a class="btn btn-primary pt-3 pb-3 pr-5 pl-5" style="font-size:20px" href="{{route('edit.daysheet', $daysheet->daysheet_id)}}">
                <span class="fa fa-edit mb-2" style="font-size:80px"></span><br>
                Edit Daysheet
            </a>
        </div>
        @endif
    </div>

    {{-- <div class="row mb-2">
        <div class="col">
            <table class="mt-3 table table-bordered table-sm nowrap" style="width: 100%;">
                <thead>
                    <tr class="bg-dark text-white">
                        <th colspan="5" class="text-center pt-2 pb-2 ">POS Logs</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>#</th>
                        <th>Description</th>
                        <th>Log Date</th>
                        <th>Created At</th>
                        <th>Created By</th>
                    </tr>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($logs as $l)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>{{$l->log_description}}</td>
                            <td>{{date('d/m/Y h:i A', strtotime($l->log_date))}}</td>
                            <td>{{date('d/m/Y h:i A', strtotime($l->created_at))}}</td>
                            <td>{{$l->first_name.' '.$l->last_name}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div> --}}

</div>
</div>
@endsection



@section('extra-scripts')
{{-- <script src="/assets/js/jspdf.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<script>
    $('body').addClass('print');
function print_pdf(){
    $('.no-print').hide();
    var elementHTML = $(document.body).html();
    var opt = {
        margin:       0.1,
        filename:     '{{"Daysheet - ". $warehouse->warehouse_name ." - ". $date}}',
        image:        { type: 'jpeg', quality: 1 },
        html2canvas:  { scale: 1 },
        jsPDF:        { unit: 'in', format: 'A4', orientation: 'portrait' }
    };
    var worker = html2pdf().set(opt).from(elementHTML).save();
    $('.no-print').show();


}

$(document).keydown(function(e){
    if(e.which == 13){
        return false;
    }
});

$('.print_pdf').click(function(){

    window.scrollTo(0, 0);
    window.print();
    //print_pdf();


});
    console.log('after');
</script>

@endsection
