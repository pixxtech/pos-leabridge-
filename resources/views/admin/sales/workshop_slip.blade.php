<?php
    use App\Models\WorkshopProducts;
    use App\Models\Deposits;
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/png" href="/storage/{{$settings->favicon}}" />
    <title>Workshop Slip {{$workshop['job_id']}} | {{$workshop['warehouse_name']}}</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <script src="/assets/libs/jquery/jquery.min.js"></script>
    <style type="text/css">
        .bg-grey{
            background-color: #eee;
        }
        body{
            margin:0;
            padding:0;
            font-size: 14px;
            line-height: 24px;
            font-family: 'Ubuntu', sans-serif;
        }
        * {
            box-sizing:border-box;
        }
        .btn {
            padding: 7px 10px;
            text-decoration: none;
            border: none;
            display: block;
            text-align: center;
            margin: 7px;
            cursor:pointer;
        }

        .btn-info {
            background-color: #999;
            color: #FFF;
        }

        .btn-primary {
            background-color: #6449e7;
            color: #FFF;
            width: 100%;
        }
        td,
        th,
        tr,
        table {
            border-collapse: collapse;
        }
        tr {border-bottom: 1px dotted #ddd;}
        td,th {padding: 7px 0;width: 50%;}

        table {width: 100%;}
        tfoot tr th:first-child {text-align: left;}

        .centered {
            text-align: center;
            align-content: center;
        }
        small{font-size:11px;}
        .float-left{
            float: left;
        }
        .float-right{
            float: right;
        }

        .clear-float{
            clear: both;
        }

        .invoice-data{
            width: 793px;
            margin: 20px;
            overflow: hidden;
            padding: 10px;
        }

        /* .invoice-data .header-part{
            width:50%;
        } */
        .invoice-data .invoice-header{
            display:flex;
            justify-content: space-between;
            align-items: flex-end;
        }


        .invoice-data .header-part .logo-area img{
            max-width: 200px;
            margin-bottom:30px;
            margin-left:55px;
        }

        .invoice-data .header-part p{
            text-align:center;
            font-size:18px;
        }

        .invoice-data .header-part .address{
            padding-left:40px;
            text-align:right;
            font-size:18px;
            line-height:35px;
            text-transform:uppercase;
        }

        .invoice-data .header-part .address .web,.invoice-data .header-part .address .tel{
            font-size:20px;
            font-weight:bold;
        }
        .invoice-data .header-part .address .mail, .invoice-data .header-part .address .web{
            text-transform:none!important;
        }

        .invoice-data .header-part .address .invoice{
            font-size: 22px;
            text-transform:uppercase;
            font-weight:bold
        }

        .invoice-data .customer, .invoice-data .date{
            margin-top:20px;
            font-size:18px;
            overflow: hidden;
        }
        .invoice-data .customer span, .invoice-data .date span{
            width:100%;
            min-height:28px;
            border-bottom:2px dotted #000;
            display:inline-block;
        }
        .invoice-data .customer span:nth-child(1){
            margin-left: 30px;
            width:calc(100% - 30px);
        }
        .invoice-data .customer span:nth-child(1):before{
            content: 'To:';
            font-size: 18px;
            margin-left:-30px;
        }

        .invoice-data .date span:nth-child(1){
            width:calc(70% - 90px);
            margin-left:75px;
            margin-right:55px;
        }
        .invoice-data .date span:nth-child(1):before{
            content: 'Ref. No:';
            font-size: 18px;
            margin-left:-75px;
        }
        .invoice-data .date span:nth-child(2){
            width:40px;
            margin-right:10px;
        }
        .invoice-data .date span:nth-child(2):before{
            content: 'Date:';
            font-size: 18px;
            margin-left:-60px;
            font-weight:bold;
        }
        .invoice-data .date span:nth-child(3),.invoice-data .date span:nth-child(4) {
            width:40px;
            margin-right:10px;
        }
        .invoice-data .date span:nth-child(3):before, .invoice-data .date span:nth-child(4):before{
            content: '/';
            font-size: 18px;
            margin-left:-10px;
            font-weight:bold;
        }

        .list table{
            width:100%;
            margin-top:30px;
            border:1px solid #000;
        }
        .list table tr{
            border:1px solid #000;
        }
        .list table tr td, .list table tr th{
            border:1px solid #000;
            padding: 5px 10px;
            text-align:center;
        }
        .list table tr td:nth-child(2), .list table tr th:nth-child(2){
            text-align:left;
        }

        #large-invoice span{
            font-size: 20px;
        }
        #large-invoice .customer span{
            line-height: 36px;
        }

        @media print {
            * {
                font-size:12px;
                line-height: 20px;
            }
            .bg-grey{
                background:transparent;
            }
            td,th {padding: 5px 0;}
            .hidden-print, .no-print {
                display: none !important;
            }
            
            @page { margin: 0; } body { margin: 0.5cm; margin-bottom:1.6cm; }
        }
       
    </style>
  </head>
<body>

<div style="max-width:400px;margin:0 auto">
        @php $url = url()->previous(); @endphp
    <div class="hidden-print">
        <table>
            <tr>
                <td><a href="{{route('pos')}}" class="btn btn-info"><i class="fa fa-arrow-left"></i> POS</a> </td>
                <td><button onclick="thermal_print();" class="btn btn-primary"><i class="dripicons-print"></i> Print</button></td>
            </tr>
        </table>
        <br>
    </div>

    <div id="receipt-data">
        <div class="centered">
            <h3 class='only-workshop'>Qoutation Slip</h3>
            @if(!empty($workshop["warehouse_image"]))
                <img src="/storage/{{$workshop["warehouse_image"]}}" style="margin:10px 0;height:50px;">
            @endif

            <h2>{{$workshop["warehouse_name"]}}</h2>

            <p>Address: {{$workshop["warehouse_address"]}}
                <br>Phone No.: {{$workshop["warehouse_phone"]}}
            </p>
        </div>
       

        <p> <strong>Quotation #: {{$workshop["job_id"]}}</strong><br>
            Date: {{date('d-m-Y h:i A', strtotime($workshop["created_at"]))}}<br>
            @if ($workshop["customer_id"] == 0 )
            Customer: -----
            @elseif($workshop["customer_id"] != '0')
            Customer: {{$workshop['customer']->customer_name}}<br>
                @if(!empty($workshop['customer']->customer_phone))
                    Tel: {{$workshop['customer']->customer_phone}}
                @endif
            @else
            Biller: {{$workshop['biller']->first_name.' '.$workshop['biller']->last_name}}
            @endif

        </p>
        <table>
            <tbody>
                @foreach($workshop['products'] as $p)
                <tr>
                    <td colspan="2"><strong>{{$p['product_name']}}</strong> <br>{{$p['quantity']}} <span class='price'>x {{$settings->currency.number_format((float)($p['sub_total'] / $p['quantity']), 2, '.', '')}}</span></td>
                    <td style="text-align:right;vertical-align:bottom">
                        <span class='product_price price'>{{$settings->currency.number_format((float)$p['sub_total'], 2, '.', '')}}</span>
                    </td>
                </tr>
                @endforeach

                @foreach($workshop['services'] as $p)
                <tr>
                    <td colspan="2"><strong>{{$p['service_name']}}</strong> <br>{{$p['quantity']}} <span class='price'>x {{$settings->currency.number_format((float)($p['sub_total'] / $p['quantity']), 2, '.', '')}}</span></td>
                    <td style="text-align:right;vertical-align:bottom">
                        <span class='product_price price'>{{$settings->currency.number_format((float)$p['sub_total'], 2, '.', '')}}</span>
                    </td>
                </tr>
                @endforeach

                @foreach($workshop['gen_products'] as $p)
                <tr>
                    <td colspan="2"><strong>{{(!empty($p['general_title'])) ? $p['general_title'] : $p['general_product_name']}}</strong> <br>{{$p['quantity']}} <span class='price'>x {{$settings->currency.number_format((float)($p['sub_total'] / $p['quantity']), 2, '.', '')}}</span></td>
                    <td style="text-align:right;vertical-align:bottom">
                        <span class='product_price price'>{{$settings->currency.number_format((float)$p['sub_total'], 2, '.', '')}}</span>
                    </td>
                </tr>
                @endforeach

                
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2"><span class='price'>Total</span></th>
                    <th style="text-align:right"><span class='price'>{{$settings->currency.number_format((float)$workshop["total_bill"], 2, '.', '')}}</span></th>
                </tr>
                <tr class='only-receipt'>
                    <th colspan="3">VAT inc. (Where applicable)</th>
                </tr>
                <tr class='only-receipt'>
                    <th colspan="2">Grand total</th>
                    <th style="text-align:right">{{$settings->currency.number_format((float)$workshop["total_bill"], 2, '.', '')}}</th>
                </tr>
            </tfoot>
        </table>
        <table class='only-receipt'>
            <tbody>
                <tr><td class="centered" colspan="3">
                    <div class="term-condition">
                    @if (!empty($workshop["warehouse_website"]))
                        For full T&C please visit <br>
                            <span style='text-transform:lowercase'>{{ $workshop["warehouse_website"] }}</span> <br>
                    @endif

                    Thank you for shopping with us. Please come again
                    </div>
                    </td></tr>
            </tbody>
        </table>
        <div class="workshop-description only-workshop" style="text-align:left">
            <h4>Workshop Instruction</h4>
            @if(!$workshop['description'])
                ----
            @endif
            {{$workshop['description']}}
        </div>
        <div class="centered only-receipt" style="margin:30px 0 50px">
            <small>Invoice Generated By {{$workshop["warehouse_name"]}}.
            </small>
        </div>

    </div>
</div>

@if (!empty($workshop))
<div id="large-invoice" class="bg-grey" style="margin:0 auto;width:833px;" >
    <div class="invoice-data">
        <div class="invoice-header">
            <div class="header-part">
                <div class="logo-area">
                    <img src="/storage/{{$workshop["warehouse_image"]}}">
                </div>
                <p>
                    Same Day Repair Service Available<br>
                    Second Hand | New Bicycles<br>
                    Spares | Repairs & Accessories<br>
                </p>
            </div>
            <div class="header-part" style="margin-top:70px;">
                <div class="address">
                    {{$workshop["warehouse_address"]}}<br>
                    <span class="tel">Tel: {{$workshop["warehouse_phone"]}}</span><br>
                    <span class="web">
                        @if (!empty($workshop["warehouse_website"]))
                                {{ $workshop["warehouse_website"] }}
                        @endif
                    </span><br>
                    <span class="mail">{{$workshop["warehouse_email"]}}</span><br>
                    <span class="invoice">Workshop Job No: {{$workshop["job_id"]}}</span><br>
                </div>

            </div>
        </div>

        <div class="clear-float"></div>

        <div class="customer">
            @if ($workshop["customer_id"] == 0)
            <span> --- </span>
            @else

            <span> &nbsp;
                {{$workshop['customer']->customer_name}}
            </span>
            <span>
                Phone: {{$workshop['customer']->customer_phone}}
            </span>
            <span>
                {{ $workshop['customer']->customer_address }} - {{ $workshop['customer']->customer_postcode }}
            </span>
            <span>
                @if($workshop['bike_make']) Make: {{$workshop['bike_make']}}, @endif @if($workshop['bike_model']) Model: {{$workshop['bike_model']}}, @endif @if($workshop['bike_colour']) Color: {{$workshop['bike_colour']}} @endif
            </span>
            @endif
        </div>
        <div class="date">
            <span> &nbsp;{{ $workshop['job_id'] }} </span>
            <span>&ensp; {{date('d', strtotime($workshop["created_at"]))}} </span>
            <span>&ensp; {{date('m', strtotime($workshop["created_at"]))}} </span>
            <span>&ensp; {{date('y', strtotime($workshop["created_at"]))}} </span>
        </div>

        <div class="list">
            <table style="max-width:100%;">
                <thead>
                    <tr>
                        <th rowspan="2" style="width:100px;max-width:100px;">QTY</th>
                        <th rowspan="2" style="min-width:585px;">Description</th>
                        <th colspan="2" style="width:150px;">Total</th>
                    </tr>
                    <tr>
                        <th style="width:75px;">{{$settings->currency}}</th>
                        <th style="width:75px;text-align:center;">P</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($workshop['products'] as $p)
                    <tr>
                        <td style="width:100px;max-width:100px;">{{$p['quantity']}}</td>
                        <td>{{$p['product_name']}}</td>
                        <td style="width:75px;">{{number_format((float)($p['sub_total'] / $p['quantity']), 2, '.', '')}}</td>
                        <td style="width:75px;">{{number_format((float)$p['sub_total'], 2, '.', '')}}</td>
                    </tr>
                    @endforeach

                    @foreach($workshop['services'] as $p)
                    <tr>
                        <td style="width:100px;max-width:100px;">{{$p['quantity']}}</td>
                        <td>{{$p['service_name']}}</td>
                        <td style="width:75px;">{{number_format((float)($p['sub_total'] / $p['quantity']), 2, '.', '')}}</td>
                        <td style="width:75px;">{{number_format((float)$p['sub_total'], 2, '.', '')}}</td>
                    </tr>
                    @endforeach

                    @foreach($workshop['gen_products'] as $p)
                    <tr>
                        <td style="width:100px;max-width:100px;">{{$p['quantity']}}</td>
                        <td>{{(!empty($p['general_title'])) ? $p['general_title'] : $p['general_product_name']}}</td>
                        <td style="width:75px;">{{number_format((float)($p['sub_total'] / $p['quantity']), 2, '.', '')}}</td>
                        <td style="width:75px;">{{number_format((float)$p['sub_total'], 2, '.', '')}}</td>
                    </tr>
                    @endforeach

                    @foreach($workshop['gen_services'] as $p)
                    <tr>
                        <td style="width:100px;max-width:100px;">{{$p['quantity']}}</td>
                        <td>{{$p['general_title']}}</td>
                        <td style="width:75px;">{{number_format((float)($p['sub_total'] / $p['quantity']), 2, '.', '')}}</td>
                        <td style="width:75px;">{{number_format((float)$p['sub_total'], 2, '.', '')}}</td>
                    </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align:left;">
                        &ensp;</td>
                    </tr>
                    <tr>
                        <td rowspan="4"></td>
                        <td style="text-align:right;max-width:30px;">Sub Total</td>
                        <td>{{number_format((float)$workshop['total_bill'], 2, '.', '')}}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="text-align:right;">VAT (inc.)</td>
                        <td>20.00%</td>
                        <td></td>
                    </tr>
                    
                    <tr>
                        <td style="text-align:right;">Initial Deposit</td>
                        <td>{{number_format((float) $workshop['deposit_taken'], 2, '.', '')}}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="text-align:right;">Pending Amount</td>
                        <td>{{number_format((float)$workshop['total_bill'] - (float) $workshop['deposit_taken'], 2, '.', '')}}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            <strong style="font-size:18px;">
                                Collection Date &amp; Time:
                                {{date('D, d M Y', strtotime($workshop['due_date']))}} at
                                {{date('h:i A', strtotime($workshop['due_date']))}}
                            </strong>
                        </td>
                    </tr>
                    {{-- <tr>
                        <td style="text-align:right;">Total</td>
                        <td>{{number_format((float)$workshop["total_bill"], 2, '.', '')}}</td>
                        <td></td>
                    </tr> --}}
                </tfoot>
            </table>
        </div>

        <div class="terms" style="font-size:12px;line-height:18px;padding-bottom:20px;">
            <ul>
                <li>All Bicycles left at {{ $workshop["warehouse_name"] }} are at owner's risk.</li>
                <li>{{ $workshop["warehouse_name"] }} take great care of all bicycles but shall not be liable for any cosmetic damage, done during the service, which has no impact upon performance. </li>
                <li>{{ $settings->currency }}35 per week or {{ $settings->currency }}7 per day will be charged for storage after mutually agreed time of collection.</li>
                <li>* Subjects to availability of spare &amp; parts</li>
                <li>After service/repairs, if any adjustment is needed, please bring your bike within 7 days.</li>
                <li><strong>Note: </strong>Without Service receipt additional work would not be carried out.</li>
            </ul>
            <p>I agree to hand over my bicycle to {{ $workshop["warehouse_name"] }} for repair and have read and understood all terms and conditions. </p>

            <span style="width: 48%;display:inline-block;padding-top:10px;">Signature: </span>
            <span style="width: 48%;display:inline-block;padding-top:10px;">Name:
                @if ($workshop["customer_id"] != '0')
                {{$workshop['customer']->customer_name}}
                @endif
            </span>
        </div>

    </div>
</div>
@endif

<script type="text/javascript">
   
    function print_large() {
        $('#large-invoice').removeClass('hidden-print');
        window.print()
    }
    function thermal_print() {
        $('#large-invoice').addClass('hidden-print');
        $('#receipt-data').removeClass('hidden-print');
        $('#invoice-workshop-data').removeClass('hidden-print');
        window.print()
    }
    
</script>

</body>
</html>
