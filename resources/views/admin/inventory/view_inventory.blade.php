@extends('admin.app')
@section('title', 'Inventory')
@section('page-class', 'sidebar-enable vertical-collpsed')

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
                        <h4 class="mb-0">Inventory</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row mb-3">

                <div class="col-sm-8">
                    <div class="card">
                        <div class="card-body">
                            <div>
                                <h3 class="mb-3">Inventory</h3>
                            </div>
                            <div class="row">
                                @foreach($warehouses as $w)
                                    <div class="col-sm-6 mb-3">
                                        <div class="card bg-dark text-white hover-light-9">
                                            <div class="card-header bg-warning pt-3">
                                                <h4 class="text-white mb-0"><a class="text-white stretched-link" href="{{route('view.warehouse.inventory', $w->id)}}">{{$w->warehouse_name}}</a></h4>
                                            </div>
                                            <div class="card-body pt-1">
                                                <p class="mb-1 mt-1">New Parts: <span data-plugin="counterup">{{$w['new_parts']}}</span></p>
                                                <p class="mb-1 mt-1">Old Parts: <span data-plugin="counterup">{{$w['old_parts']}}</span></p>
                                                <p class="mb-1 mt-1">New Accessories: <span data-plugin="counterup">{{$w['new_accessories']}}</span></p>
                                                <p class="mb-1 mt-1">Old Accessories: <span data-plugin="counterup">{{$w['old_accessories']}}</span></p>
                                                <p class="mb-1 mt-1">Boxed Bikes: <span data-plugin="counterup">{{$w['box_bikes']}}</span></p>
                                                <p class="mb-1 mt-1">Bikes on Hold: <span data-plugin="counterup">{{$w['hold_bikes']}}</span></p>
                                                <p class="mb-1 mt-1">Produced Bikes: <span data-plugin="counterup">{{$w['produced_bikes']}}</span></p>
                                            </div>
                                        </div>
                                        
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <h3>Inventory Functions</h3>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <a class="btn btn-lg btn-dark btn-block pt-3 pb-3 hover-light-9 text-center" href="{{route('add.instant.product')}}">
                                        <span class="fa fa-plus text-warning" style="font-size:60px"></span><br>
                                        <span class="text-white pt-3 pb-2 d-block">Add Instant Product</span>
                                    </a>
                                </div>
                                <div class="col-6 mb-3">
                                    <a class="btn btn-lg btn-dark btn-block pt-3 pb-3 hover-light-9 text-center" href="{{route('amend.product.stock')}}">
                                        <span class="fa fa-edit text-warning" style="font-size:60px"></span><br>
                                        <span class="text-white pt-3 pb-2 d-block">Amend Product Stock</span>
                                    </a>
                                </div>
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
    </script>
@endsection
