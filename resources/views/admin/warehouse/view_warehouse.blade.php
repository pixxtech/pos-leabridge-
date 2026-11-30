@extends('admin.app')
@section('title', 'Warehouses')

@section('navbar')
 @include('components.admin-nav')
@endsection


@section('content')
<div class="main-content">
			<div class="page-content">
				<div class="container-fluid">
					<div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">Warehouses</h4>
    
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                        <li class="breadcrumb-item active">Warehouses</li>
                                    </ol>
                                </div>
    
                            </div>
                        </div>
                    </div>
                    <div class="row">  
                        <div class="col-xl-12 mb-3">
                            <a href="{{route('add.warehouse')}}" class="btn btn-success"><span class="fa fa-plus"></span> Add Warehouse</a>
                        </div> 
                    </div>
					<div class="row">

                        @foreach ($warehouses as $war)
						<div class="col-xl-4 col-sm-6">
							<div class="card">
								<div class="card-body">
									<div class="d-flex align-items-start">
										<div class="flex-shrink-0 me-4">
											<div class="avatar-sm"> <span class="avatar-title bg-soft-primary text-primary font-size-16 rounded-circle">
                                                {{$war['warehouse_name'][0]}}
                                                    </span> </div>
										</div>
										<div class="flex-grow-1 align-self-center">
											<div class="border-bottom pb-1">
												<h5 class="text-truncate font-size-16 mb-1"><a href="#" class="text-dark">{{$war['warehouse_name']}}</a></h5>
                                                @if($war['status'])
                                                    <span class="badge bg-soft-success">Active</span>
                                                @else
                                                    <span class="badge bg-soft-danger">Inactive</span>
                                                @endif
											</div>
											<div class="row">
												<div class="col-6">
													<div class="mt-3">
														<p class="text-muted mb-2">Products</p>
														<h5 class="font-size-16 mb-0">-</h5> </div>
												</div>
												<div class="col-6">
													<div class="mt-3">
														<p class="text-muted mb-2">Wallet Balance</p>
														<h5 class="font-size-16 mb-0">$9,852</h5> </div>
												</div>
											</div>
                                            <div class="row mt-3">
                                                <div class="col-6">
                                                    <a href="{{route('edit.warehouse', $war['id'])}}" class="form-control btn btn-success btn-sm ">Edit</a>
                                                </div>
                                                @if ($war['id'] != "1")
                                                <div class="col-6">
                                                    <a href="{{route('delete.warehouse', $war['id'])}}" class="form-control btn btn-danger btn-sm ">Delete</a>    
                                                </div>
                                                @endif
                                            </div>
										</div>
									</div>
								</div>
							</div>
						</div>
						@endforeach
						
					</div>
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
            $("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf","colvis"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
        });
    </script>

@endsection