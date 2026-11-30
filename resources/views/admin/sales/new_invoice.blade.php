<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/png" href="/storage/{{$settings->favicon}}" />
    <title>Invoice {{$order_details['order']->invoice_no}} | {{$order_details['order']->warehouse_name}}</title>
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
            .hidden-print {
                display: none !important;
            }
            .invoice-data{
                width:210mm;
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
            @if(!empty($order_details['order']->warehouse_image))
                <img src="/storage/{{$order_details['order']->warehouse_image}}" style="margin:10px 0;height:50px;">
            @endif

            <h2>{{$order_details['order']->warehouse_name}}</h2>

            <p>Address: {{$order_details['order']->warehouse_address}}
                <br>Phone No.: {{$order_details['order']->warehouse_phone}}
            </p>
        </div>
        {{-- @php
            echo "<pre>";
                print_r($order_details);
        @endphp --}}

        <p> <strong>Invoice #: {{$order_details['order']->invoice_no}}</strong><br>
            Date: {{date('d-m-Y h:i A', strtotime($order_details['order']->created_at))}}<br>
            Reference: {{$order_details['order']->ref_no}}<br>
            @if ($order_details['order']->customer_id == '0' && $order_details['order']->payment_method != 'Cash Withdraw')
            Customer: {{$order_details['order']['customer']}}
            @elseif($order_details['order']->customer_id != '0' && $order_details['order']->payment_method != 'Cash Withdraw')
            Customer: {{$order_details['order']['customer']->customer_name}}
            @else
            Biller: {{$order_details['order']['biller']->first_name.' '.$order_details['order']['biller']->last_name}}
            @endif

        </p>
        <table>
            <tbody>
                @foreach($order_details['order']['products'] as $p)
                <tr>
                    <td colspan="2"><strong>{{$p->variation_name}}</strong> <br>{{$p->quantity}} x {{$settings->currency.number_format((float)($p->sub_total / $p->quantity), 2, '.', '')}}</td>
                    <td style="text-align:right;vertical-align:bottom">{{$settings->currency.number_format((float)$p->sub_total, 2, '.', '')}}</td>
                </tr>
                @endforeach

                @foreach($order_details['order']['services'] as $s)
                <tr>
                    <td colspan="2"><strong>{{$s->service_name}}</strong><br>{{$s->quantity}} x {{$settings->currency.number_format((float)($s->sub_total / $s->quantity), 2, '.', '')}}</td>
                    <td style="text-align:right;vertical-align:bottom">{{$settings->currency.number_format((float)$s->sub_total, 2, '.', '')}}</td>
                </tr>
                @endforeach

                @foreach($order_details['order']['gen_products'] as $gp)
                <tr>
                    <td colspan="2"><strong>{{(!empty($gp->product_sale_note)) ? $gp->product_sale_note : $gp->general_product_name}}</strong><br>{{$gp->quantity}} x {{$settings->currency.number_format((float)($gp->sub_total / $gp->quantity), 2, '.', '')}}</td>
                    <td style="text-align:right;vertical-align:bottom">{{$settings->currency.number_format((float)$gp->sub_total, 2, '.', '')}}</td>
                </tr>
                @endforeach

                @foreach($order_details['order']['general'] as $g)
                <tr>
                    @if ($g->workshop_job_id == '0')
                        <td colspan="2"><strong>{{$g->is_general_title}}</strong><br>{{$g->quantity}} x {{$settings->currency.number_format((float)($g->sub_total / $g->quantity), 2, '.', '')}}</td>
                        <td style="text-align:right;vertical-align:bottom">{{$settings->currency.number_format((float)$g->sub_total, 2, '.', '')}}</td>
                    @else
                        <td colspan="3"><strong>{{$g->is_general_title}}</strong><br> </td>
                    @endif
                </tr>
                @endforeach

                @if (!empty($workshop) )


                    @foreach($workshop['products'] as $p)
                        <tr><td colspan="2"><strong>{{$p['product_name']}}</strong><br>{{$p['quantity']}} x {{$settings->currency.number_format((float)($p['sub_total'] / $p['quantity']), 2, '.', '')}}</td>
                            <td style="text-align:right;vertical-align:bottom">{{$settings->currency.number_format((float)$p['sub_total'], 2, '.', '')}}</td>
                        </tr>        
                    @endforeach

                    @foreach($workshop['services'] as $s)
                        <tr>
                            <td colspan="2"><strong>{{$s['service_name']}}</strong><br>{{$s['quantity']}} x {{$settings->currency.number_format((float)($s['sub_total'] / $s['quantity']), 2, '.', '')}}</td>
                            <td style="text-align:right;vertical-align:bottom">{{$settings->currency.number_format((float)$s['sub_total'], 2, '.', '')}}</td>
                        </tr>
                    @endforeach

                    @foreach($workshop['gen_products'] as $gp)
                        <tr>
                            <td colspan="2"><strong>{{(!empty($gp['product_sale_note'])) ? $gp['product_sale_note'] : $gp['general_product_name']}}</strong><br>{{$gp['quantity']}} x {{$settings->currency.number_format((float)($gp['sub_total'] / $gp['quantity']), 2, '.', '')}}</td>
                            <td style="text-align:right;vertical-align:bottom">{{$settings->currency.number_format((float)$gp['sub_total'], 2, '.', '')}}</td>
                        </tr>
                    @endforeach

                    @foreach($workshop['gen_services'] as $g)
                        <tr>
                            <td colspan="2"><strong>{{$g['general_title']}}</strong><br>{{$g['quantity']}} x {{$settings->currency.number_format((float)($g['sub_total'] / $g['quantity']), 2, '.', '')}}</td>
                            <td style="text-align:right;vertical-align:bottom">{{$settings->currency.number_format((float)$g['sub_total'], 2, '.', '')}}</td>
                        </tr>
                    @endforeach
                    
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2">Total</th>
                    <th style="text-align:right">{{$settings->currency.number_format((float)$order_details['order']->total_amount, 2, '.', '')}}</th>
                </tr>
                {{-- @if($order_details['order']->order_tax) --}}
                <tr>
                    <th colspan="3">VAT inc. (Where applicable)</th>
                    {{-- <th style="text-align:right">{{$settings->currency.number_format((float)$order_details['order']->order_tax, 2, '.', '')}}</th> --}}
                    {{-- <th style="text-align:right">{{--$settings->currency.number_format((float)$order_details['order']->order_tax, 2, '.', '') </th> --}}
                </tr>
                {{-- @endif --}}
                @if($order_details['order']->order_discount)
                <tr>
                    <th colspan="2">Order Discount</th>
                    <th style="text-align:right">-{{$settings->currency.number_format((float)$order_details['order']->order_discount, 2, '.', '')}}</th>
                </tr>
                @endif
                @if($order_details['order']->coupon_discount)
                <tr>
                    <th colspan="2">Coupon Discount</th>
                    <th style="text-align:right">{{$settings->currency.number_format((float)$order_details['order']->coupon_discount, 2, '.', '')}}</th>
                </tr>
                @endif
                @if($order_details['order']->order_shipping)
                <tr>
                    <th colspan="2">Shipping Cost</th>
                    <th style="text-align:right">{{$settings->currency.number_format((float)$order_details['order']->order_shipping, 2, '.', '')}}</th>
                </tr>
                @endif
                <tr>
                    <th colspan="2">Grand total</th>
                    <th style="text-align:right">{{$settings->currency.number_format((float)$order_details['order']->grand_total, 2, '.', '')}}</th>
                </tr>
                @if (!empty($workshop) )
                <tr>
                    <th colspan="2">Workshop Total</th>
                    <th style="text-align:right">{{$settings->currency.number_format((float)$workshop['total_bill'], 2, '.', '')}}</th>
                </tr>
                <tr>
                    <th colspan="2">Initial Deposit</th>
                    <th style="text-align:right">{{$settings->currency.number_format((float)$workshop['total_bill'], 2, '.', '')}}</th>
                </tr>
                <tr>
                    <th colspan="2">Pending Amount</th>
                    <th style="text-align:right">{{$settings->currency.number_format((float)$workshop['total_bill'] - (float) $workshop['deposit_taken'], 2, '.', '')}}</th>
                </tr>
                @endif
                {{-- <tr>
                    @php
                        $numberToWords = new NumberToWords();
                        if(\App::getLocale() == 'ar' || \App::getLocale() == 'hi' || \App::getLocale() == 'vi')
                            $numberTransformer = $numberToWords->getNumberTransformer('en');
                        else
                            $numberTransformer = $numberToWords->getNumberTransformer(\App::getLocale());
                        $numberInWords = $numberTransformer->toWords($order_details['order']->grand_total);
                    @endphp
                    <th class="centered" colspan="3">In Words: <span>{{$settings->currency}}</span> <span>{{str_replace("-"," ",$numberInWords)}}</span></th>
                </tr> --}}
            </tfoot>
        </table>
        <table>
            <tbody>
                <tr style="background-color:#ddd;">
                    <td style="padding: 5px;width:30%">Paid By: {{$order_details['order']->payment_method}}</td>
                    <td style="padding: 5px;width:40%">Amount: {{$settings->currency.number_format((float)$order_details['order']->paid_amount, 2, '.', '')}}</td>
                    <td style="padding: 5px;width:30%">Change: {{$settings->currency.number_format((float)($order_details['order']->paid_amount - $order_details['order']->grand_total), 2, '.', '')}}</td>
                </tr>
                @if ($order_details['order']->amount_split)
                    @foreach ( $split_amount as $sa )
                    <tr style="background-color:#ddd;">
                        <td style="padding: 5px;width:30%"></td>
                        <td style="padding: 5px;width:40%">{{$sa->entry_type}}: {{$settings->currency.number_format((float)$sa->amount, 2, '.', '')}}</td>
                        <td style="padding: 5px;width:30%"></td>
                    </tr>
                    @endforeach
                @endif
                <tr><td class="centered" colspan="3">
                        For full T&C please visit <br>
                        @php
                            $base_url = preg_replace('#^https?://#i', '', URL::to('/'));
                            $base_url = preg_replace('#^http?://#i', '', URL::to('/'));
                        @endphp
                        <span style='text-transform:lowercase'>{{ $base_url }}</span> <br>
                    Thank you for shopping with us. Please come again</td></tr>
            </tbody>
        </table>
        <div class="centered" style="margin:30px 0 50px">
            <div>
                <img src="data:image/png;base64,{{DNS1D::getBarcodePNG($order_details['order']->ref_no, 'C39')}}" alt="barcode" />
            </div>
            <small>Invoice Generated By {{$order_details['order']->warehouse_name}}.
            </small>
        </div>

    </div>
</div>


@if (!empty($workshop) )
<div id="large-invoice" class="bg-grey" style="margin:0 auto;width:833px;" >
    <div class="hidden-print" style="max-width:400px;margin:0 auto">
        <table>
            <tr>
                <td><a href="{{$url}}" class="btn btn-info"><i class="fa fa-arrow-left"></i> Back</a> </td>
                <td><button onclick="print_large();" class="btn btn-primary"><i class="dripicons-print"></i> Print</button></td>
            </tr>
        </table>
        <br>
    </div>

    <div class="invoice-data">
        <div class="invoice-header">
            <div class="header-part">
                <div class="logo-area">
                    <img src="/storage/{{$order_details['order']->warehouse_image}}">
                </div>
                <p>
                    Same Day Repair Service Available<br>
                    Second Hand | New Bicycles<br>
                    Spares | Repairs & Accessories<br>
                </p>
            </div>
            <div class="header-part" style="margin-top:70px;">
                <div class="address">
                    {{$order_details['order']->warehouse_address}}<br>
                    <span class="tel">Tel: {{$order_details['order']->warehouse_phone}}</span><br>
                    <span class="web">
                        @php
                            $base_url = str_replace('https://','',$base_url);
                            $base_url = str_replace('http://','',$base_url);
                        @endphp
                        {{$base_url}}</span><br>
                    <span class="mail">{{$order_details['order']->warehouse_email}}</span><br>
                    <span class="invoice">Invoice No: {{$order_details['order']->invoice_no}}</span><br>
                </div>

            </div>
        </div>

        <div class="clear-float"></div>

        <div class="customer">
            <span> &nbsp;
                @if ($order_details['order']->customer_id != '0' && $order_details['order']->payment_method != 'Cash Withdraw')
                {{$order_details['order']['customer']->customer_name}}
                @endif
            </span>
            <span>
                @if ($order_details['order']->customer_id == '0' && $order_details['order']->payment_method != 'Cash Withdraw')
                    ---
                @elseif($order_details['order']->customer_id != '0' && $order_details['order']->payment_method != 'Cash Withdraw')
                {{ $order_details['order']['customer']->customer_address }} - {{ $order_details['order']['customer']->customer_postcode }}
                @endif
            </span>
        </div>
        <div class="date">
            <span> &nbsp;{{ $workshop['job_id'] }} </span>
            <span>&ensp; {{date('d', strtotime($order_details['order']->created_at))}} </span>
            <span>&ensp; {{date('m', strtotime($order_details['order']->created_at))}} </span>
            <span>&ensp; {{date('y', strtotime($order_details['order']->created_at))}} </span>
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

                    @foreach($workshop['services'] as $s)
                    <tr>
                        <td style="width:100px;max-width:100px;">{{$s['quantity']}}</td>
                        <td>{{$s['service_name']}}</td>
                        <td style="width:75px;">{{number_format((float)($s['sub_total'] / $s['quantity']), 2, '.', '')}}</td>
                        <td style="width:75px;">{{number_format((float)$s['sub_total'], 2, '.', '')}}</td>
                    </tr>
                    @endforeach

                    @foreach($workshop['gen_products'] as $gp)
                    <tr>
                        <td style="width:100px;max-width:100px;">{{$gp['quantity']}}</td>
                        <td>{{$gp['general_product_name']}}</td>
                        <td style="width:75px;">{{number_format((float)($gp['sub_total'] / $gp['quantity']), 2, '.', '')}}</td>
                        <td style="width:75px;">{{number_format((float)$gp['sub_total'], 2, '.', '')}}</td>
                    </tr>
                    @endforeach

                    @foreach($workshop['gen_services'] as $g)
                    <tr>
                        <td style="width:100px;max-width:100px;">{{$g['quantity']}}</td>
                        <td>{{$g['general_title']}}</td>
                        <td style="width:75px;">{{number_format((float)($g['sub_total'] / $g['quantity']), 2, '.', '')}}</td>
                        <td style="width:75px;">{{number_format((float)$g['sub_total'], 2, '.', '')}}</td>
                    </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    {{-- <tr>
                        <td colspan="2" style="text-align:left;">Payment Method: {{$order_details['order']->payment_method}}</td>
                        <td></td>
                        <td></td>
                    </tr> --}}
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
                        @if ($order_details['order']->order_tax_rate != '0')
                        <td>20.00%</td>
                        {{-- <td>20.00%{{number_format((float)$order_details['order']->order_tax_rate, 2, '.', '')}}%</td>     --}}
                        @endif
                        <td></td>
                    </tr>
                    {{-- <tr>
                        <td style="text-align:right;">Discount</td>
                        <td>-{{number_format((float)$order_details['order']->order_discount, 2, '.', '')}}</td>
                        <td></td>
                    </tr> --}}
                    {{-- <tr>
                        <td style="text-align:right;">Shipping</td>
                        <td>{{number_format((float)$order_details['order']->order_shipping, 2, '.', '')}}</td>
                        <td></td>
                    </tr> --}}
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
                        <td>{{number_format((float)$order_details['order']->grand_total, 2, '.', '')}}</td>
                        <td></td>
                    </tr> --}}
                </tfoot>
            </table>
        </div>

        <div class="terms" style="font-size:12px;line-height:18px;padding-bottom:20px;">
            <ul>
                <li>All Bicycles left at {{ $order_details['order']->warehouse_name }} are at owner's risk.</li>
                <li>{{ $order_details['order']->warehouse_name }} take great care of all bicycles but shall not be liable for any cosmetic damage, done during the service, which has no impact upon performance. </li>
                <li>{{ $settings->currency }}35 per week or {{ $settings->currency }}7 per day will be charged for storage after mutually agreed time of collection.</li>
                <li>* Subjects to availability of spare &amp; parts</li>
            </ul>
            <p>I agree to hand over my bicycle to {{ $order_details['order']->warehouse_name }} for repair and have read and understood all terms and conditions. </p>

            <span style="width: 48%;display:inline-block;padding-top:10px;">Signature: </span>
            <span style="width: 48%;display:inline-block;padding-top:10px;">Name:
                @if ($order_details['order']->customer_id != '0' && $order_details['order']->payment_method != 'Cash Withdraw')
                {{$order_details['order']['customer']->customer_name}}
                @endif
            </span>
        </div>

    </div>
</div>
@endif

<script type="text/javascript">
    function thermal_print() {
        $('#large-invoice').addClass('hidden-print');
        $('#receipt-data').removeClass('hidden-print');
        window.print()
    }
    @if (!empty($do_print) && $do_print == '1')
        setTimeout(thermal_print, 1000);
    @endif
    function print_large() {
        $('#large-invoice').removeClass('hidden-print');
        $('#receipt-data').addClass('hidden-print');
        window.print()
    }
</script>

</body>
</html>
