<?php use App\Models\Settings;
$settings = Settings::web_settings();
?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <meta name="googlebot" content="noindex">
        <title>@yield('title') | PixxTech</title>
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        @if (!empty($settings->favicon))
           <link rel="shortcut icon" href="/storage/{{$settings->favicon}}">
        @else
            <link rel="shortcut icon" href="/assets/images/favicon.ico">
        @endif

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.2/basic.min.css" integrity="sha512-MeagJSJBgWB9n+Sggsr/vKMRFJWs+OUphiDV7TJiYu+TNQD9RtVJaPDYP8hA/PAjwRnkdvU+NsTncYTKlltgiw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Bootstrap Css -->
        <link href="/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <link href="/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
        <link href="/assets/libs/spectrum-colorpicker2/spectrum.min.css" rel="stylesheet" type="text/css">
        <link href="/assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link href="/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="/assets/libs/@chenfengyuan/datepicker/datepicker.min.css">
        <!-- Icons Css -->
        <link href="/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->

        <script src="https://code.iconify.design/1/1.0.7/iconify.min.js"></script>
        {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> --}}
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
        <link href="/assets/libs/magnific-popup/magnific-popup.css" rel="stylesheet" type="text/css">

        <link href="/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <link href="/assets/css/style.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
        <link rel="stylesheet" href="/assets/pos/vendor/bootstrap/css/bootstrap-select.min.css" type="text/css">
    </head>
    <body  data-sidebar="dark" {{--data-topbar="dark"--}} class="@yield('title') @yield("page-class")">

        <div id="layout-wrapper">
        @yield('navbar')


        @yield('content')


    </div>
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <script>
                        document.write(new Date().getFullYear())
                        </script> © {{$settings->web_name}} </div>
                    <div class="col-sm-6">
                        <div class="text-sm-end d-none d-sm-block"> Crafted with <i class="mdi mdi-heart text-danger"></i> by <a href="#" target="_blank" class="text-reset">{{$settings->web_name}}</a> </div>
                    </div>
                </div>
            </div>
        </footer>
            <!-- JAVASCRIPT -->

            <script src="https://code.iconify.design/1/1.0.7/iconify.min.js"></script>
            <script src="/assets/libs/jquery/jquery.min.js"></script>
            <script src="/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
            <script src="/assets/libs/metismenu/metisMenu.min.js"></script>
            <script src="/assets/libs/simplebar/simplebar.min.js"></script>
            <script src="/assets/libs/node-waves/waves.min.js"></script>
            <script src="/assets/libs/waypoints/lib/jquery.waypoints.min.js"></script>
            <script src="/assets/libs/jquery.counterup/jquery.counterup.min.js"></script>

            <!-- apexcharts -->
            {{-- <script src="/assets/libs/apexcharts/apexcharts.min.js"></script> --}}
            {{-- <script src="/assets/js/pages/dashboard.init.js"></script> --}}
            <!-- parsleyjs -->

            <script src="/assets/libs/parsleyjs/parsley.min.js"></script>

            <!-- plugins -->
            <script src="/assets/libs/select2/js/select2.min.js"></script>
            <script src="/assets/libs/spectrum-colorpicker2/spectrum.min.js"></script>
            <script src="/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
            <script src="/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
            <script src="/assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js"></script>
            <script src="/assets/libs/@chenfengyuan/datepicker/datepicker.min.js"></script>
            <script type="text/javascript" src="/assets/pos/vendor/bootstrap/js/bootstrap-select.min.js"></script>
            <!-- init js -->
            <script src="/assets/js/pages/form-advanced.init.js"></script>
            <script src="/assets/js/pages/form-validation.init.js"></script>
            <script src="/assets/libs/magnific-popup/jquery.magnific-popup.min.js"></script>

            <!-- lightbox init js-->
            <script src="/assets/js/pages/lightbox.init.js"></script>
            <!-- App js -->
            <script src="/assets/js/app.js"></script>
            <script src="/assets/js/js.js"></script>
            <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

            @yield('extra-scripts')


        </body>
        </html>
