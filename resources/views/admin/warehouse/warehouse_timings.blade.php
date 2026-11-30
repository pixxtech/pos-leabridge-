@extends('admin.app')
@section('title', 'Warehouse Timings')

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
                            <h4 class="mb-0">Warehouse Timings</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Warehouse</a></li>
                                    <li class="breadcrumb-item active">Warehouse Timings</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                    @if($errors->any())   
                        <div class="alert mt-2 mb-2 alert-danger">
                            @foreach ( $errors->all() as $i )
                                <li> {{$i}}</li>
                            @endforeach    
                        </div>
                    @endif
                    @if(session()->has('error'))   
                        <div class="alert mt-2 mb-2 alert-danger">
                            {{session('error')}}
                        </div>
                    @endif
                    @if(session()->has('success'))   
                        <div class="alert mt-2 mb-2 alert-success">
                            {{session('success')}}
                        </div>
                    @endif

                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Timings</h4>
                                <form action="{{route('warehouse.timings')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse_id">Warehouse</label>
                                                <select class="form-control select2" name="warehouse_id" id="warehouse_id">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="sun_opening">Sunday Opening</label>
                                                <input type="time" class="form-control" id="sun_opening" name="sun_opening" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="sun_closing">Sunday Closing</label>
                                                <input type="time" class="form-control" id="sun_closing" name="sun_closing" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="mon_opening">Monday Opening</label>
                                                <input type="time" class="form-control" id="mon_opening" name="mon_opening" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="mon_closing">Monday Closing</label>
                                                <input type="time" class="form-control" id="mon_closing" name="mon_closing" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="tue_opening">Tuesday Opening</label>
                                                <input type="time" class="form-control" id="tue_opening" name="tue_opening" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="tue_closing">Tuesday Closing</label>
                                                <input type="time" class="form-control" id="tue_closing" name="tue_closing" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="wed_opening">Wednesday Opening</label>
                                                <input type="time" class="form-control" id="wed_opening" name="wed_opening" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="wed_closing">Wednesday Closing</label>
                                                <input type="time" class="form-control" id="wed_closing" name="wed_closing" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="thu_opening">Thursday Opening</label>
                                                <input type="time" class="form-control" id="thu_opening" name="thu_opening" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="thu_closing">Thursday Closing</label>
                                                <input type="time" class="form-control" id="thu_closing" name="thu_closing" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="fri_opening">Friday Opening</label>
                                                <input type="time" class="form-control" id="fri_opening" name="fri_opening" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="fri_closing">Friday Closing</label>
                                                <input type="time" class="form-control" id="fri_closing" name="fri_closing" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="sat_opening">Saturday Opening</label>
                                                <input type="time" class="form-control" id="sat_opening" name="sat_opening" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="sat_closing">Saturday Closing</label>
                                                <input type="time" class="form-control" id="sat_closing" name="sat_closing" value="" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Update Warehouse Timings</button>
                                        </div>
                                    </div>
                                </form>
                                
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                </div>
                
                
            </div>
        </div>
        
    </div>
@endsection



@section('extra-scripts')
<script>
    $(document).ready(function(){
        $('#warehouse_id').change(function(){
            var w = $('#warehouse_id').val();
            console.log(w);
            console.log($('#sun_opening').val());
            $.ajax({
                url: '{{route("warehouse.timings")}}/'+w,
                success: function(r){
                    console.log(r);
                    
                    $('#sun_opening').attr('value', r.sun_opening);
                    $('#sun_closing').attr('value', r.sun_closing);
                    $('#mon_opening').attr('value', r.mon_opening);
                    $('#mon_closing').attr('value', r.mon_closing);
                    $('#tue_opening').attr('value', r.tue_opening);
                    $('#tue_closing').attr('value', r.tue_closing);
                    $('#wed_opening').attr('value', r.wed_opening);
                    $('#wed_closing').attr('value', r.wed_closing);
                    $('#thu_opening').attr('value', r.thu_opening);
                    $('#thu_closing').attr('value', r.thu_closing);
                    $('#fri_opening').attr('value', r.fri_opening);
                    $('#fri_closing').attr('value', r.fri_closing);
                    $('#sat_opening').attr('value', r.sat_opening);
                    $('#sat_closing').attr('value', r.sat_closing);
                    
                }
            });
        });
    });
</script>
@endsection