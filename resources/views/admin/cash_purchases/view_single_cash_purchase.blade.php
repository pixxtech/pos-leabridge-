@extends('admin.app')
@section('title', 'Cash Purchases')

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
                            <h4 class="mb-0">Cash Purchases</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                    <li class="breadcrumb-item active">Cash Purchases</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    <div class="col-12">
                        <span class="btn btn-primary sys-icon-btn print-page"><i class="fa fa-print"></i></span>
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

                <div class="row">
                    <div class="col-12">
                        <div class="page" size="A4">
                            <div class="row">
                                <div class="col-8"><h3>Cash Purchase Form</h3></div>
                                <div class="col-4 text-right"><img src="/storage/{{$warehouse['warehouse_image']}}" style="max-width:250px;width:100%;"></div>
                            </div>
                            <div class="row">
                                <div class="col-8"><p>This is a digital print of the form submitted by our software.</p></div>
                                <div class="col-4 text-right"><p>{{date('d / m / Y', strtotime($purchase->cash_purchase_time))}}</p></div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr class="bg-dark">
                                                <td colspan="2" class="text-white">Individual Details</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <strong>Cash Purchase ID </strong>
                                                    <br>
                                                    {{$purchase->cash_purchase_id}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <strong>Name </strong>
                                                    <br>
                                                    {{$purchase->customer_name}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <strong>Address </strong>
                                                    <br>
                                                    {{$purchase->customer_address}} - {{$purchase->customer_postcode}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:50%">
                                                    <strong>Telephone </strong>
                                                    <br>
                                                    {{$purchase->customer_phone}}
                                                </td>
                                                <td style="width:50%">
                                                    <strong>Email </strong>
                                                    <br>
                                                    {{$purchase->customer_email}}
                                                </td>
                                            </tr>
            
                                            <tr class="bg-dark">
                                                <td colspan="2" class="text-white">Cash Purchase Details</td>
                                            </tr>
                                            <tr>
                                                <td style="width:50%">
                                                    <strong>Product </strong>
                                                    <br>
                                                    @if ($purchase->is_bike)
                                                        Bike
                                                    @else
                                                        Accessories/Parts/Gears
                                                    @endif
                                                </td>
                                                <td style="width:50%">
                                                    <strong>Amount </strong>
                                                    <br>
                                                    {{$settings->currency}}{{$purchase->cash_purchase_amount}}
                                                </td>
                                            </tr> 
                                            <tr class="bg-dark">
                                                <td colspan="2" class="text-white">Product Details</td>
                                            </tr>
                                            @foreach ($purchase->details as $d)
                                                <tr>
                                                    <td class="">
                                                        <strong>{{$d->question_title}}</strong>
                                                    </td>
                                                    <td>
                                                    @if (!empty($d->question_answer))
                                                        @if ($d->question_type == 'file')
                                                            <a href="/storage/{{$d->question_answer}}" download><span class="fa fa-download"></span> Attachment</a>
                                                        @else
                                                            {{$d->question_answer}}
                                                        @endif
                                                    @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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
<style>
    .page{
        width: 210mm;
        min-height:295mm;
        border: 1px solid #eee;
        background: #fff;
        padding:5mm;
        overflow: hidden;
    }
</style>
@endsection

