@extends('admin.app')
@section('title', 'Dashboard')

@section('navbar')
 @include('components.admin-nav')
@endsection


@section('content')
<style>
    .card{
        height:100%;
    }
</style>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                    <div class="text-bold text-danger">Trial Version Only
                    <br>
                    <small class="text-bold text-danger">This is just a demo trial account. All Data will be reset after 24 hours.</small>
                    <h4 class="mb-0 mt-3">
                        {{--$warehouse['warehouse_name']--}}
                        Inventory Management System
                         - Dashboard</h4>
                    </div>


                        {{-- <img src="/s" --}}

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row mb-3">

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="float-end mt-2">
                                <div id="total-revenue-chart"></div>
                            </div>
                            <div>
                                <h4 class="mb-1 mt-1"></h4>
                                <p class="text-muted mb-0">Product Syncing System</p>
                            </div>


                            <p class="text-muted mt-3 mb-0"><a href='{{route('sync.products')}}' target="_blank"> <span class="text-success me-1">Sync Products</span> </a> </p>
                        </div>
                    </div>
                </div>

                @if($role['is_admin'])
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="float-end mt-2">
                                <div id="orders-chart"> </div>
                            </div>
                            <div>
                                <h4 class="mb-1 mt-1"><span data-plugin="counterup">{{$today_orders}}</span></h4>
                                <p class="text-muted mb-0">Today Orders</p>
                            </div>
                            <p class="text-muted mt-3 mb-0"><a href="{{route('pos')}}"> <span class="text-info me-1"><i class="mdi mdi-arrow-up-bold me-1"></i>Enter POS</span></a></p>
                        </div>
                    </div>
                </div>
                @endif
                <!-- end col-->
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="float-end mt-2">
                                <div id="customers-chart"> </div>
                            </div>
                            <div>
                                <h4 class="mb-1 mt-1"><span data-plugin="counterup">{{$total_available_stock}}</span></h4>
                                <p class="text-muted mb-0">Available Stock</p>
                            </div>
                            <p class="text-muted mt-3 mb-0"><a href="{{route('add.stock.page')}}"> <span class="text-info me-1"><i class="mdi mdi-arrow-up-bold me-1"></i>Add Stock</span></a></p>
                        </div>
                    </div>
                </div>
            </div>
            @if($role['is_admin'])
            <div class="row mb-3">

                <div class="col-sm-4 col-md-2">
                    <div class="card">
                        <div class="card-body">
                            <div class="float-end mt-2">
                                <div id="orders-chart"> </div>
                            </div>
                            <div>
                                <h4 class="mb-1 mt-1 text-center"><span class="fa fa-user" style="font-size:60px"></span></h4>
                                <p class="text-muted mb-0"></p>
                            </div>
                            <p class="text-muted text-center mt-3 mb-0"><a target="_blank" href="{{route('pos.open.previous.register')}}" class="stretched-link"> <span class="text-info me-1">Open Sale Register</span></a></p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            <div class="row mb-3">
                @if($role['is_pos'] || $role['is_admin'])
                    <div class="col-sm-4 col-md-2">
                        <div class="card">
                            <div class="card-body">
                                <div class="float-end mt-2">
                                    <div id="orders-chart"> </div>
                                </div>
                                <div>
                                    <h4 class="mb-1 mt-1 text-center"><span class="fa fa-user" style="font-size:60px"></span></h4>
                                    <p class="text-muted mb-0"></p>
                                </div>
                                <p class="text-muted text-center mt-3 mb-0"><a target="_blank" href="{{route('add.pos.customer')}}" class="stretched-link"> <span class="text-info me-1">Register New Customer</span></a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <div class="card">
                            <div class="card-body">
                                <div class="float-end mt-2">
                                    <div id="orders-chart"> </div>
                                </div>
                                <div>
                                    <h4 class="mb-1 mt-1 text-center"><span class="fa fa-exchange-alt" style="font-size:60px"></span></h4>
                                    <p class="text-muted mb-0"></p>
                                </div>
                                <p class="text-muted text-center mt-3 mb-0"><a target="_blank" href="{{route('add.cash.purchase')}}" class="stretched-link"> <span class="text-info me-1">Cash Purchase Form</span></a></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-md-2">
                        <div class="card">
                            <div class="card-body">
                                <div class="float-end mt-2">
                                    <div id="orders-chart"> </div>
                                </div>
                                <div>
                                    <h4 class="mb-1 mt-1 text-center"><span class="fa fa-mars-double" style="font-size:60px"></span></h4>
                                    <p class="text-muted mb-0"></p>
                                </div>
                                <p class="text-muted text-center mt-3 mb-0"><a target="_blank" href="{{route('add.part.ex')}}" class="stretched-link"> <span class="text-info me-1">PartEx Form</span></a></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-md-2">
                        <div class="card">
                            <div class="card-body">
                                <div class="float-end mt-2">
                                    <div id="orders-chart"> </div>
                                </div>
                                <div>
                                    <h4 class="mb-1 mt-1 text-center"><span class="fa fa-mars-double" style="font-size:60px"></span></h4>
                                    <p class="text-muted mb-0"></p>
                                </div>
                                <p class="text-muted text-center mt-3 mb-0"><a target="_blank" href="{{route('customer.interface.links')}}" class="stretched-link"> <span class="text-info me-1">Customer Interface QR Code</span></a></p>
                            </div>
                        </div>
                    </div>
                @endif
                @if($role['is_admin'])
                <div class="col-sm-4 col-md-2">
                    <div class="card">
                        <div class="card-body">
                            <div>
                                <h4 class="mb-1 mt-1 text-center"><span class="fa fa-user" style="font-size:60px"></span></h4>
                                <p class="text-muted mb-0"></p>
                            </div>
                            <p class="text-muted text-center mt-3 mb-0"><a href="{{route('check.customer.sales')}}" class="stretched-link"> <span class="text-info me-1">Check Customer Sales</span></a></p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="row mt-4">
                {{-- <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <div id="bar-chart"></div>

                        </div>
                    </div>
                </div> --}}
                {{-- <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <div id="donut"></div>

                        </div>
                    </div>
                </div> --}}
            </div>

            <div class="row mt-3 pb-3 mb-3">
            @if(!empty($pending_registers) && $role['is_admin'])
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h4>Pending Register For Closing</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-stripped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Opening Amount</th>
                                        <th>Shop</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pending_registers AS $pr)
                                        <tr>
                                            <td>{{$loop->index + 1}}</td>
                                            <td>{{date('d-m-Y', strtotime($pr->opening_time))}}</td>
                                            <td>{{$pr->opening_amount}}</td>
                                            <td>{{$pr->warehouse_name}}</td>
                                            <td>
                                                <a href="{{route('reports.day.sheet').'?date='.date('d-m-Y', strtotime($pr->opening_time)).'&w='.$pr->warehouse_id}}" class="btn btn-info btn-sm" target="_blank" title="Submit Daysheet"><span class="fa fa-forward"></span></a>
                                                @if($role['is_admin'])
                                                    <a href="{{route('pos.delete.register', $pr->register_id)}}" class="btn btn-danger btn-sm " title='Delete'><span class="fa fa-times"></span></a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
            </div>
        </div>
    </div>
</div>

@endsection



@section('extra-scripts')
<script>
    //i = 0;
    $(document).ready(function(){
        $("#entry-text").keypress(function(e){
             if(e.which == 13) {
                let key = $("#entry-text").val();
                if(key === "123456789"){
                    console.log("working", e)
                    window.location = "/pos"
                }

            }

            // $("span").text(i += 1);
        });
    });
</script>
<script src="/assets/libs/apexcharts/apexcharts.min.js"></script>
	<script>
        var colorPalette = ['#00D8B6','#008FFB',  '#FEB019', '#FF4560', '#775DD0'];

        var options = {
            series: [
                @if($role['is_admin'])
                    @foreach($warehouses as $w)
                        {
                            name: '{{$w["warehouse_name"]}}',
                            type: 'column',
                            data: [
                                @foreach($dates as $k => $t)
                                    @if(empty($w['sales'][$k]['total']))
                                        0,
                                    @else
                                    {{$w['sales'][$k]['total'].', '}}
                                    @endif
                                @endforeach
                            ]
                        },
                    @endforeach
                @else
                    {
                        name: '{{$warehouse["warehouse_name"]}}',
                        type: 'column',
                        data: [
                            @foreach($dates as $k => $t)
                                @if(empty($warehouse['sales'][$k]['total']))
                                    0,
                                @else
                                {{$warehouse['sales'][$k]['total'].', '}}
                                @endif
                            @endforeach
                        ]
                    }

                @endif
                ],
                chart: {
                    height: 350,
                    type: 'line',
                    stacked: false
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    width: [1, 1, 4]
                },
                title: {
                    text: 'Weekly Sales Analysis ({{$dates[0] . " - " . end($dates)}})',
                    align: 'center'
                },
                xaxis: {
                    categories: [
                            "@php echo implode('","', $dates) @endphp"
                        ],
                },
                yaxis: [{
                    axisTicks: {
                        show: true,
                    },
                    axisBorder: {
                        show: true,
                        color: '#008FFB'
                    },
                    labels: {
                        style: {
                            colors: '#008FFB',
                        }
                    },
                    title: {
                        text: "Sales Amount ({{$settings->currency}})",
                        style: {
                        color: '#008FFB',
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                }

                ],
                tooltip: {
                fixed: {
                    enabled: true,
                    position: 'topLeft', // topRight, topLeft, bottomRight, bottomLeft
                    offsetY: 30,
                    offsetX: 60
                },
                },
                legend: {
                horizontalAlign: 'left',
                offsetX: 40
                }
            };

            if (document.querySelector("#bar-chart")) {
                var chart = new ApexCharts(document.querySelector("#bar-chart"), options);
                chart.render();
            }


            var optionDonut = {
                    chart: {
                        type: 'donut',
                        width: '100%',
                        height: 400
                    },
                    dataLabels: {
                        enabled: false,
                    },
                    plotOptions: {
                        pie: {
                            customScale: 0.8,
                            donut: {
                                size: '75%',
                            },
                            offsetY: 20,
                        },
                        stroke: {
                            colors: undefined
                        }
                    },
                    colors: colorPalette,
                    title: {
                        text: 'Weekly Department Sales',
                        style: {
                            fontSize: '18px'
                        }
                    },
                    series: [{{$new_bikes}}, {{$old_bikes}}, {{$services_sale}}, {{$cash_sale}}, {{$card_sale}}],
                    labels: ['New Bikes - {{$new_bikes}}', '2nd Hand Bikes - {{$old_bikes}}', 'Services - {{$services_sale}}', 'Cash Sale - {{$cash_sale}}', 'Card Sales - {{$card_sale}}'],
                    legend: {
                        position: 'left',
                        offsetY: 80
                    }
            };
            if (document.querySelector("#donut")) {
                var donut = new ApexCharts(
                document.querySelector("#donut"),
                optionDonut
                )
                donut.render();
            }
    </script>
@endsection
