@extends('admin.app')
@if(isset($start))
    @section('title', 'Cash Book Details '.date('d/m/Y', strtotime($start)).' - '.date('d/m/Y', strtotime($end)))
@else
    @section('title', 'Cash Book Details')
@endif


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
                            <h4 class="mb-0">Cash Book List</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Accounts</a></li>
                                    <li class="breadcrumb-item active">Cash Book List</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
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


                <div class="row">
                    <div class="col-xl-12" @if (empty($entries)) style='min-height:100vh;'@endif>
                        <div class="card">
                            <div class="card-body">
                                <h5>Search Cash Book Entries</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="{{route('cash.book.details')}}" method="post">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Date</label>
                                                            <div class="input-group" id="datepicker4">
                                                                <input type="date" class="form-control" name="start_date" value="{{ isset($start) ? date('Y-m-d', strtotime($start)) : date('Y-m-d', strtotime('today -1 month')) }}" required>


                                                                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">End Date</label>
                                                            <div class="input-group" id="datepicker4">
                                                                <input type="date" class="form-control" name="end_date" value="{{ isset($end) ? date('Y-m-d', strtotime($end)) : date('Y-m-d', strtotime('today')) }}" required>
                                                                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>


                                                   

                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <button class="btn btn-primary form-control mt-4" type="submit">Search Cash Book Entries</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                            </div>
                        </div>
                    </div>
                </div>

                @if (!empty($entries))
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Cash Book Entries {{date('d/m/Y', strtotime($start))}} - {{date('d/m/Y', strtotime($end))}}</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>Balance</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($entries as $e)
                                            <tr>
                                                <td>
                                                    @if(!empty($e["entry_id"]))
                                                        <a target="_blank" href="{{route('cash.book.delete', $e['entry_id'])}}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to Delete this entry?');"><span class="fa fa-times"></span></a>
                                                    @endif
                                                </td>
                                                <td>{{!empty($e['entry_date'])  ? date("d/m/Y", strtotime($e['entry_date'])) : ""}}</td>
                                                <td>{{$e['description']}}</td>
                                                <td>{{!empty($e['debit']) ? $e['debit'] : ''}}</td>
                                                <td>{{!empty($e['credit']) ? $e['credit'] : ''}}</td>
                                                <td>{{$e['balance']}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                </div>
                @endif


            </div>
            <!-- container-fluid -->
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
        $("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf","colvis"], "pageLength": 100,
            fixedColumns: true,
            "ordering": false}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
        $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>
@endsection
