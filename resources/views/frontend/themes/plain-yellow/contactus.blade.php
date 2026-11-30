@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'About Us')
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
                <li><a href="{{route('homepage')}}">Home</a></li>
                <li class="active">Contact Us</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')
<div class="contact-main-page mt-60 mb-40 mb-md-40 mb-sm-40 mb-xs-40">
    
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-lg-8 col-md-8 col-sm-7">
                <div class="contact-page-side-content">
                    <h3 class="contact-page-title">Contact Us</h3>
                    <div class="single-contact-block">
                        <h4>We Open at</h4>
                        <table class="table table-bordered table-hover">
                            <tbody>
                                <tr>
                                    <th>Monday – Friday</th>
                                    <td>{{date('h:i A', strtotime($timings->mon_opening)) .' — '. date('h:i A', strtotime($timings->mon_closing))}}</td>
                                </tr>
                                <tr>
                                    <th>Saturday</th>
                                    <td>{{date('h:i A', strtotime($timings->sat_opening)) .' — '. date('h:i A', strtotime($timings->sat_closing))}}</td>
                                </tr>
                                <tr>
                                    <th>Sunday</th>
                                    <td>{{date('h:i A', strtotime($timings->sun_opening)) .' — '. date('h:i A', strtotime($timings->sun_closing))}}</td>
                                </tr>
                                <tr>
                                    <th>Bank Holiday</th>
                                    <td>10:00 AM — 5:00 PM</td>
                                </tr>
                            </tbody>
                        </table>


                    </div>

                    <h4>Find Us</h4>
                    {{-- <p class="contact-page-message mb-25">{{$settings->meta_description}}</p> --}}
                    <div class="single-contact-block">
                        <h4><i class="fa fa-fax"></i> Address</h4>
                        <p>{{$settings->web_address}}</p>
                    </div>
                    <div class="single-contact-block">
                        <h4><i class="fa fa-phone"></i> Phone</h4>
                        <p>{{$settings->admin_phone}}</p>
                    </div>
                    <div class="single-contact-block last-child">
                        <h4><i class="fa fa-envelope-o"></i> Email</h4>
                        <p>{{$settings->admin_mail}}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-5">
                <div class="contact-form-content pt-sm-55 pt-xs-55">
                    <h3 class="contact-page-title">Send Us a Direct Message</h3>
                    <div class="contact-form">
                        <p class="form-messege"></p>
                        <form  id="contact-form" action="{{route('send.mail')}}" method="post">
                            @csrf
                            <div class="form-group">
                                <label>Your Name <span class="required">*</span></label>
                                <input type="text" name="name" id="name" required>
                            </div>
                            <div class="form-group">
                                <label>Your Email <span class="required">*</span></label>
                                <input type="email" name="email" id="email" required>
                            </div>
                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" name="subject" id="subject">
                            </div>
                            <div class="form-group mb-30">
                                <label>Your Message</label>
                                <textarea name="message" id="message" ></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" id="submit" class="li-btn-3">Send</button>
                            </div>
                        </form>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>
<div class="container-fluid mb-60">
    <div id="google-map"></div>
</div>
@endsection
{{-- Main Content --}}
@section('extra-scripts')
<script src="https://maps.google.com/maps/api/js?&amp;libraries=geometry&amp;v=3.22&amp;key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE"></script>
            
<script>
    // When the window has finished loading create our google map below
    google.maps.event.addDomListener(window, 'load', init);
    function init() {
        var mapOptions = {
            mapId: "5759afe754ed245a",
            zoom: 16,
            scrollwheel: false,
            center: new google.maps.LatLng(51.49863608483553, -0.05940236684282266), // sensor=falserk
           
        };        
        var mapElement = document.getElementById('google-map');
        // Create the Google Map using our element and options defined above
        var map = new google.maps.Map(mapElement, mapOptions);
        // Let's also add a marker while we're at it
        var marker = new google.maps.Marker({
            position: new google.maps.LatLng(51.49863608483553, -0.05940236684282266),
            map: map,
            title: '{{$settings->web_name}} - {{$settings->web_address}}',
            animation: google.maps.Animation.BOUNCE,
            //icon: 'https://developers.google.com/maps/documentation/javascript/examples/full/images/beachflag.png'
            icon: "{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/map-marker.png')}}"
        });
    }
</script>

<script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/ajax-mail.js')}}"></script>
@endsection