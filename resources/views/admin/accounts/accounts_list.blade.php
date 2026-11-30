@extends('admin.app')
@section('title', 'Accounts List')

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
                            <h4 class="mb-0">Accounts List</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Accounts</a></li>
                                    <li class="breadcrumb-item active">Accounts List</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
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
                    <div class="col-md-4">
                        <div>
                            <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-xl"><i class="mdi mdi-plus me-1"></i>  Add Account</button>
                        </div>
                    </div>
                    <div class="modal fade bs-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="myExtraLargeModalLabel">Add Account</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form class="needs-validation" novalidate action="{{route('accounts.save')}}" method="post">
                                        @csrf
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="account_name">Account Title</label>
                                                    <input type="text" class="form-control" id="account_name" name="account_name" placeholder="Account Title" required>
                                                    <div class="invalid-feedback">
                                                        Provide a Correct Account Title
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="account_number">Account #</label>
                                                    <input type="text" class="form-control" id="account_number" name="account_number" placeholder="Account Number" required>
                                                    <div class="invalid-feedback">
                                                        Provide a Correct Account Number
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="initial_balance">Initial Balance</label>
                                                    <input data-toggle="touchspin" value="@if(old('initial_balance')) {{old('initial_balance')}} @else 0.0 @endif" type="text" data-step="0.1" data-decimals="2" name="initial_balance" data-bts-prefix="{{$settings->currency}}">
                                                    <div class="invalid-feedback">
                                                        Provide a Correct Account Balance
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="account_description">Description</label>
                                                    <textarea class="form-control" id="account_description" name="account_description" placeholder="Description"></textarea>
                                                    <div class="invalid-feedback">
                                                        Provide a Correct Account Description
                                                    </div>
                                                </div>
                                            </div>
                                            @if($is_admin)
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="warehouse_id">Warehouse <small>Note: If for not a warehouse leave blank</small></label>
                                                    <select class="form-control" name="warehouse_id">
                                                        <option value="0">Select</option>
                                                        @foreach ($warehouses as $warehouse)
                                                            <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            @else
                                                <input type="hidden" name="warehouse_id" value="{{$warehouse}}">
                                            @endif
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <button class="btn btn-success form-control mt-4" type="submit" name="add_acc" value="1">Add</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-lg-12">
                        
                        <div class="table-responsive mb-4">
                            <table id="datatable" class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; border-spacing: 0 12px; width: 100%;">
                                <thead>
                                    <tr class="bg-transparent">
                                        <th style="width: 24px;">
                                            #
                                        </th>
                                        <th>Account Title</th>
                                        <th>Account #</th>
                                        <th>Initial Balance</th>
                                        @if($is_admin)
                                        <th>Warehouse</th>
                                        @endif
                                        <th>Note</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($accounts as $acc)
                                    <tr>
                                        <td>
                                            <div class="form-check text-center font-size-16">
                                                {{$loop->index + 1}}                                                
                                            </div>
                                        </td>
                                        
                                        <td><span class="text-dark fw-bold">{{$acc['account_name']}}</span></td>
                                        <td>
                                            {{$acc['account_number']}}
                                        </td>
                                        <td>
                                            {{$acc['initial_balance']}}
                                        </td>
                                        @if($is_admin)
                                        <td>
                                            {{$acc['warehouse']}}
                                        </td>
                                        @endif
                                        <td>
                                            {{$acc['account_description']}}
                                        </td>

                                        <td>
                                            <a href="#" class="px-3 text-primary" data-bs-toggle="modal" data-bs-target="#modal-edit-acc-{{$acc['id']}}" ><i class="fa fa-edit font-size-18"></i></a>
                                            @if($is_admin)
                                            <a href="{{route('delete.account', $acc['id'])}}" class="px-3 text-danger"><i class="fa fa-trash font-size-18"></i></a>
                                            @endif
                                            <div id="modal-edit-acc-{{$acc['id']}}" class="modal fade" tabindex="-1" aria-labelledby="#modal-edit-acc-{{$acc['id']}}-Label" aria-hidden="true">
                                                <div class="modal-dialog modal-fullscreen">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="modal-edit-acc-{{$acc['id']}}-Label">Edit {{$acc['account_name']}}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{route('accounts.save')}}" method="POST">
                                                            @csrf
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label" for="account_name">Account Title</label>
                                                                        <input type="text" class="form-control" id="account_name" name="account_name" placeholder="Account Title" value="{{$acc['account_name']}}" required>
                                                                        <div class="invalid-feedback">
                                                                            Provide a Correct Account Title
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label" for="account_number">Account #</label>
                                                                        <input type="text" class="form-control" id="account_number" name="account_number" placeholder="Account Number" value="{{$acc['account_number']}}" required>
                                                                        <div class="invalid-feedback">
                                                                            Provide a Correct Account Number
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label" for="initial_balance">Initial Balance</label>
                                                                        <input data-toggle="touchspin" value="{{$acc['initial_balance']}}" type="text" data-step="0.1" data-decimals="2" name="initial_balance" data-bts-prefix="{{$settings->currency}}">
                                                                        <div class="invalid-feedback">
                                                                            Provide a Correct Account Balance
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label" for="account_description">Description</label>
                                                                        <textarea class="form-control" id="account_description" name="account_description" placeholder="Description">{{$acc['account_description']}}</textarea>
                                                                        <div class="invalid-feedback">
                                                                            Provide a Correct Account Description
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @if($is_admin)
                                                                <div class="col-sm-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label" for="warehouse_id">Warehouse <small>Note: If for not a warehouse leave blank</small></label>
                                                                        <select class="form-control" name="warehouse_id">
                                                                            <option value="0">Select</option>
                                                                            @foreach ($warehouses as $warehouse)
                                                                                <option value="{{$warehouse['id']}}" @if($warehouse['id']==$acc['warehouse_id']) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                @else
                                                                <input type="hidden" name="warehouse_id" value="{{$warehouse}}">
                                                                @endif
                                                            </div>                                                      
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="cancel" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary waves-effect waves-light" name="acc_id" value="{{$acc['id']}}">Save changes</button>
                                                        </div>
                                                    </form>
                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- end row -->
                
            </div> <!-- container-fluid -->
        </div>
    </div>
@endsection



@section('extra-scripts')
<script src="/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <!-- Buttons examples -->
    <script src="/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
    <script src="/assets/libs/jszip/jszip.min.js"></script>
    <script src="/assets/libs/pdfmake/build/pdfmake.min.js"></script>
    <script src="/assets/libs/pdfmake/build/vfs_fonts.js"></script>
    <script src="/assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="/assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
    
    <!-- Responsive examples -->
    <script src="/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
    
    <script>
        $(document).ready(function(){
            $("#datatable").DataTable(),
            $("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf","colvis"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
        });
    </script>
@endsection