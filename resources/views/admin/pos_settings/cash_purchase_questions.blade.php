@extends('admin.app')
@section('title', 'Cash Purchase Questions')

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
                            <h4 class="mb-0">Cash Purchase Questions</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                    <li class="breadcrumb-item active">Cash Purchase Questions</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-xl-6">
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
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Add Cash Purchase Questions</h4>
                                <form class="needs-validation" novalidate action="{{route('add.cash.purchase.questions')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="question_title">Question Statement *</label>
                                                <input type="text" class="form-control" id="question_title" name="question_title" placeholder="Title ...." required autofocus>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Question Name
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="question_type">Question Type *</label>
                                                <select name="question_type" id="question_type" class="form-control" required>
                                                    <option value="text">Text</option>
                                                    <option value="checkbox">Checkbox</option>
                                                    <option value="file">File</option>
                                                </select>
                                            </div>
                                        </div>
                                         <div class="col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="default_answer">Default Answer</label>  
                                                <textarea type="text" class="form-control" id="default_answer" name="default_answer"></textarea>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class='row'>
                                       
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <input type="checkbox" id="is_required" name="is_required" value='1'>
                                                <label class="form-label" for="is_required">Is Required</label>  
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <input type="checkbox" id="for_bike" name="for_bike" value='1'>
                                                <label class="form-label" for="for_bike">For Bike</label>  
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Add Question</button>
                                        </div>
                                    </div>
                                   
                                </form>
                            </div>
                        </div>
                        <!-- end card -->
                    </div> <!-- end col -->

                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">All Questions</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Is Required</th>
                                        <th>For Bike</th>
                                        <th>Default Answer</th>
                                        
                                        {{-- <th>Action</th> --}}
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($all_questions as $q)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>{{$q->question_title}}</td>
                                                <td>
                                                    {{$q->question_type}}
                                                </td>
                                                <td>
                                                    {{($q->is_required)? "Yes" : "No"}}
                                                </td>
                                                <td>
                                                    {{($q->for_bike)? "Yes" : "No"}}
                                                </td>
                                                <td>
                                                    {{$q->default_answer}}
                                                </td>
                                                {{-- <td>
                                                    <a href="{{route('edit.user', $q->field_id)}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                    <a href="{{route('delete.user', $q->field_id)}}" class="btn btn-danger btn-sm "><span class="fa fa-times"></span></a>
                                                </td> --}}
                                            </tr>
                                        @endforeach                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end card -->
                    </div> <!-- end col -->
                </div>
 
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