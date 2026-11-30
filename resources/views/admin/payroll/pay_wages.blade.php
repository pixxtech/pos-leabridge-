@extends('admin.app')
@section('title', 'Pay Wages')


@section('navbar')
 @include('components.admin-nav')
@endsection

@section('content')
<div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row no-print">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Payroll Wages</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Payroll</a></li>
                                    <li class="breadcrumb-item active">Payroll Wages</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row no-print">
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
                        @if($is_admin)
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Load Employees</h4>
                                <form class="needs-validation" novalidate action="{{route('pay.wages')}}" method="post" autocomplete="off">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse" id="warehouse">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" @if(old('warehouse') == $warehouse['id']) selected @elseif($warehouse['id'] == $settings->warehouse) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Load Employees</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                @if (!empty($employees))
                    <form method="post" action="{{route('pay.wages')}}">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="row align-items-end ">
                                    <div class="col-sm-4 col-md-2">
                                        <div class="form-group">
                                            <label for="pay_date">Date</label>
                                            <input type="date" class="form-control" name="pay_date" id="pay_date"  placeholder="" value="{{date("Y-m-d", strtotime('today'))}}" required>
                                            <input type="hidden" class="form-control" name="pay_warehouse" value="{{$pay_warehouse}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-2">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success">Pay Wages</button>
                                        </div>
                                    </div>
                                </div>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Employee Name</th>
                                            <th>Amount</th>
                                            <th>Bonus</th>
                                            <th>Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($employees as $e)
                                        <tr>
                                            <td>{{$loop->index + 1}}</td>
                                            <td>{{$e->first_name}} {{$e->last_name}}</td>
                                            <td><input type='float' class="form-control" name="wages[{{$e->id}}]" value="0"></td>
                                            <td><input type='checkbox' name="is_bonus[{{$e->id}}]" id="is_bonus_{{$e->id}}" value="1"> <label for="is_bonus_{{$e->id}}">Bonus</label></td>
                                            <td><input type='text' class="form-control" name="notes[{{$e->id}}]" ></td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </form>
                @endif

            </div>
        </div>

    </div>
@endsection


@section('extra-scripts')

@endsection

