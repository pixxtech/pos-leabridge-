@extends('admin.app')
@section('title', 'Mechanic Timings')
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

                            <h4 class="mb-0">Mechanic Timings</h4>



                            <div class="page-title-right">

                                <ol class="breadcrumb m-0">

                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>

                                    <li class="breadcrumb-item active">Mechanic Timings</li>

                                </ol>

                            </div>



                        </div>

                    </div>

                </div>

                <!-- end page title -->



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

                        <div class="card">

                            <div class="card-body">

                                <h4 class="card-title">Mechanic Timings</h4>

                                <form class="needs-validation" novalidate action="{{route('add.mechanic')}}" method="post" id="mechanic">

                                    @csrf

                                    <div class="row">

                                        @if ($is_admin)

                                        <div class="col-12">

                                            <div class="mb-3">

                                                <label class="form-label">Select Warehouse</label>

                                                <select class="form-control select2" name="warehouse" id="warehouse" >

                                                    <option value="0">Select</option>

                                                    @foreach ($warehouses as $warehouse)

                                                        <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>

                                                    @endforeach

                                                </select>

                                                

                                            </div>

                                        </div>

                                        <div class="col-12">

                                            <div class="mb-3">

                                                <label class="form-label" for="employee">Employee</label>

                                                <select class="form-control select2" name="employee" id="employee">
                                                    <option value="0">Select</option>
                                                </select>

                                            </div>

                                        </div>
                                        @else
                                        <div class="col-12">

                                            <div class="mb-3">

                                                <label class="form-label" for="employee">Employee</label>

                                                <select class="form-control select2" name="employee">
                                                    <option value="0">Select</option>
                                                    @foreach ($users as $u)
                                                    <option value="{{$u->id}}">{{$u->first_name}} {{$u->last_name}}</option>
                                                    @endforeach
                                                </select>

                                            </div>

                                        </div>
                                        <input type="hidden" name="warehouse" value="{{$warehouse}}" >
                                        @endif
                                        <div class="col-12">

                                            <div class="mb-3">

                                                <label class="form-label" for="desc">Description</label>

                                                <textarea class="form-control" name="desc" id="desc"></textarea>

                                                <div class="invalid-feedback">

                                                    Provide a Correct Description

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="col-lg-12">

                                            <button class="btn btn-success form-control mt-4 mb-4" type="submit" id="add_mechanic">Update Mechanic Timings</button>

                                        </div>

                                    </div>
                                </form>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            {{-- <div class="col-lg-3">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="d-grid">
                                                            
                                                        </div>
                                                        <div class="row justify-content-center mt-5"> <img src="/assets/images/coming-soon-img.png" alt="" class="img-fluid d-block"> </div>
                                                        <div id="external-events" class="mt-2">
                                                            <br>
                                                            <p class="text-muted">Drag and drop your Slot or click in the calendar</p>
                                                            <div class="external-event fc-event bg-success" data-class="bg-success"> <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Available Slot </div>
                                                            <div class="external-event fc-event bg-info" data-class="bg-info"> <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Available Slot </div>
                                                            <div class="external-event fc-event bg-warning" data-class="bg-warning"> <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Available Slot </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col--> --}}
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <button class="btn font-16 btn-primary mb-2" id="btn-new-event"><i class="mdi mdi-plus-circle-outline"></i> Create a New Slot</button>
                                                        <div id="calendar"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                        </div>
                                        <div style='clear:both'></div>
                                    </div>
                                </div>
                                <div class="modal fade" id="event-modal" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header py-3 px-4 border-bottom-0">
                                                <h5 class="modal-title" id="modal-title">Event</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <form class="needs-validation" name="event-form" id="form-event" novalidate>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Slot Title</label>
                                                                <input class="form-control" placeholder="Insert Slot Title" type="text" name="title" id="event-title" required value="" />
                                                                <div class="invalid-feedback">Please provide a valid Slot Title</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Category</label>
                                                                <select class="form-control form-select" name="category" id="event-category">
                                                                    <option value="bg-success">Success</option>
                                                                    <option value="bg-info">Info</option>
                                                                    <option value="bg-warning">Warning</option>
                                                                </select>
                                                                <div class="invalid-feedback">Please select a valid Slot Class</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-6">
                                                            <button type="button" class="btn btn-danger" id="btn-delete-event">Delete</button>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-success" id="btn-save-event">Save</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- end modal-content-->
                                    </div>
                                    <!-- end modal dialog-->
                                </div>

                            </div>

                        </div>

                        <!-- end card -->

                    </div> <!-- end col -->



                    

                </div>

 

            </div> <!-- container-fluid -->

        </div>

        

    </div>

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                
                <!-- end page title -->
                
            </div>
            <!-- container-fluid -->
        </div>
    </div>




@endsection







@section('extra-scripts')
    <link href="/assets/libs/@fullcalendar/core/main.min.css" rel="stylesheet" type="text/css" />
	<link href="/assets/libs/@fullcalendar/daygrid/main.min.css" rel="stylesheet" type="text/css" />
	<link href="/assets/libs/@fullcalendar/bootstrap/main.min.css" rel="stylesheet" type="text/css" />
	<link href="/assets/libs/@fullcalendar/timegrid/main.min.css" rel="stylesheet" type="text/css" />
	
    <script src="/assets/libs/@fullcalendar/core/main.min.js"></script>
	<script src="/assets/libs/@fullcalendar/bootstrap/main.min.js"></script>
	<script src="/assets/libs/@fullcalendar/daygrid/main.min.js"></script>
	<script src="/assets/libs/@fullcalendar/timegrid/main.min.js"></script>
	<script src="/assets/libs/@fullcalendar/interaction/main.min.js"></script>
	
    {{-- <script src="/assets/js/pages/calendar.init.js"></script> --}}

    <script>
        

        $(document).ready(function(){

            $('#warehouse').change(function(){
                var w = $('#warehouse').val();

                $.ajax({

                    url: '/admin/payroll/get-employees/'+ w,

                    success: function(r){

                        $('#employee').html(r);

                        // $('select#state').select2();

                    }

                });

            });
            

            ! function(g) {
                                "use strict";

                                function e() {}
                                e.prototype.init = function() {
                                    var l = g("#event-modal"),
                                        t = g("#modal-title"),
                                        a = g("#form-event"),
                                        i = null,
                                        r = null,
                                        s = document.getElementsByClassName("needs-validation"),
                                        i = null,
                                        r = null,
                                        e = new Date,
                                        n = e.getDate(),
                                        d = e.getMonth(),
                                        o = e.getFullYear();
                                    var c = [

                                    ],
                                        v = (document.getElementById("external-events"), document.getElementById("calendar"));
                                    function u(e) {
                                        l.modal("show"), a.removeClass("was-validated"), a[0].reset(), g("#event-title").val(), g("#event-category").val(), t.text("Add Event"), r = e
                                    }
                                    var m = new FullCalendar.Calendar(v, {
                                        plugins: ["bootstrap", "interaction", "dayGrid", "timeGrid", "momentTimezonePlugin"],
                                        timeZone: 'Europe/London',
                                        editable: true,
                                        droppable: true,
                                        selectable: true,
                                        titleFormat: { // will produce something like "Tuesday, September 18, 2018"
                                            weekday: 'long'
                                        },
                                        defaultView: "timeGridWeek",
                                        themeSystem: "bootstrap",
                                        header: {
                                            left: "prev,next today",
                                            center: "title",
                                            right: "timeGridWeek,timeGridDay"
                                        },
                                        eventClick: function(e) {
                                            l.modal("show"), a[0].reset(), i = e.event, g("#event-title").val(i.title), g("#event-category").val(i.classNames[0]), t.text("Edit Event"),
                                            r = null
                                        },
                                        dateClick: function(e) {
                                            u(e)
                                        },
                                        events: c, 
                                        eventRender: function (event, element, view) {
                                            if (event.allDay === 'true') {
                                                event.allDay = true;
                                            } else {
                                                event.allDay = false;
                                                
                                            }
                                        },
                                    });
                                    m.render(), g(a).on("submit", function(e) {
                                        e.preventDefault();
                                        g("#form-event :input");
                                        var t, a = g("#event-title").val(),
                                            n = g("#event-category").val();
                                        !1 === s[0].checkValidity() ? (event.preventDefault(), event.stopPropagation(), s[0].classList.add("was-validated")) : (i ? (i.setProp("title", a), i.setProp("classNames", [n])) : (t = {
                                            title: a,
                                            start: r.date,
                                            allDay: r.allDay,
                                            className: n
                                        }, m.addEvent(t)), l.modal("hide"))
                                    }),
                                    g("#btn-delete-event").on("click", function(e) {
                                        i && (i.remove(), i = null, l.modal("hide"))
                                    }),
                                    g("#btn-new-event").on("click", function(e) {
                                        u({
                                            date: new Date,
                                            allDay: true
                                        })
                                    }),
                                    g("#employee").on("change", function(e) {

                                        var emp = $('#employee').val();
                                        var ware = $('#warehouse').val();
                                        
                                        $.ajax({

                                            url: "{{route('get.mechanic.timings')}}",
                                            data: {emp: emp, warehouse: ware},

                                            success: function(result){
                                                //window.jQuery.CalendarPage.init()
                                                if(result != null){
                                                    c = [];
                                                    $.each(result, function(index,elem){
                                                        c.push({
                                                            id: elem.id,
                                                            title: elem.slot_title,
                                                            start: new Date(elem.start_time),
                                                            end: new Date(elem.end_time),
                                                            className: elem.class_name,
                                                        });
                                                    });
                                                    m.removeAllEvents();
                                                    m.addEventSource(c);
                                                    m.refetchEvents();
                                                }
                                                
                                                console.log(c);
                                                //console.log(r);

                                                //$('#employee').html(r);

                                                // $('select#state').select2();

                                            }

                                        });


                                        
                                        
                                    }),
                                    g("#add_mechanic").on("click", function(e) {
                                        e.preventDefault();

                                        if($('#warehouse').val()=='0'){
                                            alert('Kindly Select a warehouse First');
                                            return;
                                        }
                                        if($('#employee').val()=='0'){
                                            alert('Kindly Select an employee First');
                                            return;
                                        }

                                        $.each(m.getEvents(), function(i, e){
                                            var data = '<input type="hidden" name="class_names[]" value="'+e.classNames+'">';
                                            data += '<input type="hidden" name="slot_id[]" value="'+e.id+'">';
                                            data += '<input type="hidden" name="end_time[]" value="'+e.end+'">';
                                            data += '<input type="hidden" name="start_time[]" value="'+e.start+'">';
                                            data += '<input type="hidden" name="title[]" value="'+e.title+'">';
                                            $('#mechanic').append(data);
                                        });

                                        if($('input[name="title[]"]').val()==''){
                                            alert('Kindly Enter atleast one timing Slot');
                                            return;
                                        }
                                        $('#mechanic').submit();
                                    })
                                }, g.CalendarPage = new e, g.CalendarPage.Constructor = e;


                                $('#employsee').change(function(){
                                    var emp = $('#employee').val();
                                    var ware = $('#warehouse').val();
                                    
                                    // $.ajax({

                                    //     url: "{{route('get.mechanic.timings')}}",
                                    //     data: {emp: e, warehouse: w},

                                    //     success: function(result){
                                    //         window.jQuery.CalendarPage.init()
                                    //         if(result != null)
                                            

                                    //         //console.log(r);

                                    //         //$('#employee').html(r);

                                    //         // $('select#state').select2();

                                    //     }

                                    // });

                                });



                            }(window.jQuery);
                            
                            window.jQuery.CalendarPage.init();
                            







            

        });
    </script>



@endsection