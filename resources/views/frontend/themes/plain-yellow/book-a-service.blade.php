@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'Services')
@section('page-description', $settings->meta_description)
@section('page-keywords', $settings->meta_keywords)
@section('page-author', $settings->web_name)

{{-- Meta Details --}}
@section('header-class', 'mb-0')


@section('breadcrumbs')
<div class="breadcrumb-area">
    <div class="container-fluid">
        <div class="breadcrumb-content">
            <ul>
                <li class="archive_type"><a href="#">Home</a></li>
                <li class="active">Services</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')

<div class="content-wraper pt-60 pb-60 pt-sm-30">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                
                <form id="book-a-service-form" action="#">
                    <h3>Book a service online</h3>
                    <fieldset>
                        <h4 class="mt-2">Policy</h4> 
                        <div>
                            You do not need to book services on the spot while you wait repairs, just come along to our shops for instant:
                            <ul>
                                <li><span class='fa fa-check-circle text-success' style=''></span> Puncture Repairs + Tube Change</li>
                                <li><span class='fa fa-check-circle text-success' style='font-size:10px'></span> Tyre Replacement</li>
                                <li><span class='fa fa-check-circle text-success' style='font-size:10px'></span> New Brake Pads</li>
                                <li><span class='fa fa-check-circle text-success' style='font-size:10px'></span> Minor repairs</li>
                            </ul>
                            Please ensure that we have your bike the day before or by 10am on the morning of your booking.<br>
                            Any questions, please email, <a href='mailto:info@southwarkcycles.co.uk'><span class="text-danger">info@southwarkcycles.co.uk</span></a><br> 
                            We look forward to seeing you soon!
                        </div>
                    </fieldset>
                  
                    <h3>Select a Service</h3>
                    <fieldset>
                        @foreach($services as $ser)
                            <table class="table" style='width:100%;'>
                                <col style="text-align:center;vertical-align:middle;width:10%">
                                <col style="text-align:center;vertical-align:middle;width:80%">
                                <col style="text-align:center;vertical-align:middle;">
                                <tbody> 
                                    <tr>
                                        <td style='vertical-align:middle;'><input type='radio' name="service_id" id='service_{{$ser->id}}' value='{{$ser->id}}'></td>
                                        <td style='vertical-align:middle;'>
                                           <label for='service_{{$ser->id}}'>
                                            <h6>{{$ser->service_name}}</h6>
                                           <?php 
                                                echo $ser->service_description;
                                            ?>
                                            </label>
                                        </td>
                                        <td style='vertical-align:middle;'>
                                            <label for='service_{{$ser->id}}'>
                                            {{$settings->currency.$ser->service_price}}
                                            </label>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr>
                        @endforeach
                    </fieldset>
                 
                    <h3>Booking Day</h3>
                    <fieldset>
                        <h4 class="mt-2">Select Booking Date and Time</h4>

                        <div class='row'>
                            <div class='col-6'>
                                <input type='date' name='booking_date' placeholder='Select a booking Date'>
                            </div>
                            <div class='col-6'>
                                <div class='available-dates'></div>
                            </div>
                        </div>

                        
                        {{-- <div class="ui calendar" id="example14"></div>
                        <div class="" id="date-picker"></div> --}}
                    </fieldset>
                 
                    <h3>Finish</h3>
                    <fieldset>
                        <h4 class="mt-2">Terms and Conditions</h4>
                        <input id="acceptTerms-2" name="acceptTerms" type="checkbox" class="required"> <label for="acceptTerms-2">I agree with the Terms and Conditions.</label>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection


{{-- Main Content --}}
@section('extra-scripts')

<script src="https://cdn.rawgit.com/mdehoog/Semantic-UI/6e6d051d47b598ebab05857545f242caf2b4b48c/dist/semantic.min.js"></script> 
{{-- <link href="https://cdn.rawgit.com/mdehoog/Semantic-UI/6e6d051d47b598ebab05857545f242caf2b4b48c/dist/semantic.min.css" rel="stylesheet" type="text/css" /> --}}


<style>
    .ui.calendar .calendar:focus{outline:0}.ui.calendar .ui.table.minute,.ui.calendar .ui.table.month,.ui.calendar .ui.table.year{min-width:15em}.ui.calendar .ui.table.day{min-width:18em}.ui.calendar .ui.table.hour{min-width:20em}.ui.calendar .ui.table tr td,.ui.calendar .ui.table tr th{padding:.5em;white-space:nowrap}.ui.calendar .ui.table tr th{border-left:none}.ui.calendar .ui.table tr th .icon{margin:0}.ui.calendar .ui.table tr:first-child th{position:relative;padding-left:0;padding-right:0}.ui.calendar .ui.table.day tr:first-child th{border:none}.ui.calendar .ui.table.day tr:nth-child(2) th{padding-top:.2em;padding-bottom:.3em}.ui.calendar .ui.table tr td{padding-left:.1em;padding-right:.1em}.ui.calendar .ui.table tr .link{cursor:pointer}.ui.calendar .ui.table tr .prev.link{width:14.28571429%;position:absolute;left:0}.ui.calendar .ui.table tr .next.link{width:14.28571429%;position:absolute;right:0}.ui.calendar .ui.table tr .disabled{pointer-events:none;color:rgba(40,40,40,.3)}.ui.calendar .ui.table tr td.today{font-weight:700}.ui.calendar .ui.table tr td.range{background:rgba(0,0,0,.05);color:rgba(0,0,0,.95);box-shadow:none}.ui.calendar .ui.table.inverted tr td.range{background:rgba(255,255,255,.08);color:#fff;box-shadow:none}.ui.calendar .calendar.active .ui.table tbody tr td.focus,.ui.calendar .calendar.active .ui.table.inverted tbody tr td.focus,.ui.calendar .calendar:focus .ui.table tbody tr td.focus,.ui.calendar .calendar:focus .ui.table.inverted tbody tr td.focus{box-shadow:inset 0 0 0 1px #85B7D9}
</style>

<link href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/form-steps.min.css')}}" rel="stylesheet">
<script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery.steps.min.js')}}"></script>
<script>
    $("#book-a-service-form").steps({
        headerTag: "h3",
        bodyTag: "fieldset",
        transitionEffect: "slideLeft",
        // onStepChanging: function (event, currentIndex, newIndex)
        // {
        //     // form.validate().settings.ignore = ":disabled,:hidden";
        //     // return form.valid(); 
        // },
        // onFinishing: function (event, currentIndex) 
        // {
        //     // form.validate().settings.ignore = ":disabled";
        //     // return form.valid();
        // },
        onFinished: function (event, currentIndex)
        {
            alert("Submitted!");
        }
        
    });
    $('#example14').calendar({
        inline: true,
        type: 'date'
    });
</script>

@endsection