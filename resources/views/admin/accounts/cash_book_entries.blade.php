@extends('admin.app')
@section('title', 'Cash Book Entries')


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
                            <h4 class="mb-0">Cash Book Entries List</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Accounts</a></li>
                                    <li class="breadcrumb-item active">Cash Book Entries List</li>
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
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5>Add Cash Book Entries Entries</h5>
                                <div class="row">
                                    <div class="col-md-12">
                                        <form action="{{route('cash.book.entries')}}" method="post">
                                            @csrf

                                            <div class="row mb-4 mt-4">
                                                <div class="col-sm-12"><h3>Add Entries in List</h3></div>
                                                <div class="col-sm-8">
                                                    <input class="form-control" id='new-entries' type="number" min='1' value="1" />
                                                </div>
                                                <div class="col-sm-4">
                                                    <button class="btn btn-secondary form-control" id="add-entries-list">Add Entries in List</button>
                                                </div>
                                            </div>

                                            <div class="row entry" data-index="0">
                                                <div class="col-sm-3">
                                                    <div class="mb-3">
                                                        <label class="form-label">Entry Date & Time</label>
                                                        <input class="form-control datetimepicker" type="text" name="entries[0][entry_date]"  />
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="mb-3">
                                                        <label class="form-label">Description</label>
                                                        <input class="form-control" type="text" name="entries[0][description]"  />
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="mb-3">
                                                        <label class="form-label">Amount</label>
                                                        <input class="form-control" type="text" name="entries[0][amount]"  />
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="mb-3">
                                                        <label class="form-label">Deduction</label>
                                                        <input type="checkbox" name="entries[0][is_negative]"  />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <button class="btn btn-primary form-control mt-4" type="submit">Add Entries</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




            </div>
            <!-- container-fluid -->
        </div>
    </div>
@endsection



@section('extra-scripts')
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha256-BRqBN7dYgABqtY9Hd4ynE+1slnEw+roEPFzQ7TRRfcg=" crossorigin="anonymous"></script>
<!-- Tempus Dominus JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/@eonasdan/tempus-dominus@6.9.4/dist/js/tempus-dominus.min.js" crossorigin="anonymous"></script>

<!-- Tempus Dominus Styles -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@eonasdan/tempus-dominus@6.9.4/dist/css/tempus-dominus.min.css" crossorigin="anonymous">


<script>
    $("#add-entries-list").click(function(e){
            console.log("add-entries-list");
            e.preventDefault();
            const newEntries = $("#new-entries").val();
            for (let i = 0; i < newEntries; i++) {
                const lastEntry = $('.entry').last();
                const lastIndex = parseInt(lastEntry.attr('data-index'));

                let newIndex = lastIndex + 1;


                let newEntry = lastEntry.clone();
                newEntry.attr('data-index', newIndex);
                newEntry.find('input').each(function() {
                    var nameAttr = $(this).attr('name');
                    var updatedNameAttr = nameAttr.replace(/\d+/, newIndex);
                    $(this).attr('name', updatedNameAttr);
                    $(this).val('');
                });
                lastEntry.after(newEntry);
                InitializeDatePicker(newEntry.find(".datetimepicker").get(0))
            }

        });


        function InitializeDatePicker(elem){
            const picker = new tempusDominus.TempusDominus(elem,{
                display: {
                    icons: {
                        type: 'icons',
                        time: 'dripicons-clock',
                        date: 'dripicons-calendar',
                        up: 'dripicons-chevron-up',
                        down: 'dripicons-chevron-down',
                        previous: 'dripicons-chevron-left',
                        next: 'dripicons-chevron-right',
                        today: 'dripicons-checkmark',
                        clear: 'dripicons-trash',
                        close: 'dripicons-cross'
                    },
                },
                localization: {
                    format: 'yyyy-MM-dd hh:mm:ss'
                }
            });
        }

        InitializeDatePicker(document.querySelector('.datetimepicker'));
</script>
@endsection
