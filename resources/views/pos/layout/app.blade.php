<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <meta name="googlebot" content="noindex">
        <title>Sales Panel | {{$settings->web_name}}</title>
        <link href="/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link href="/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <link href="/assets/css/style.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="/assets/pos/vendor/bootstrap/css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="/assets/pos/vendor/bootstrap/css/bootstrap-select.min.css" type="text/css">
        @if (!empty($settings->favicon))
            <link rel="shortcut icon" href="/storage/{{$settings->favicon}}">
        @else
            <link rel="shortcut icon" href="/assets/images/favicon.ico">
        @endif
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script type="text/javascript" src="/assets/pos/vendor/jquery/jquery.min.js"></script>
        <script src="/assets/pos/js/shortcuts-keys-plugin.js"></script>
        <script src="/assets/pos/js/shortcuts.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/popper.js/umd/popper.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/bootstrap/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/bootstrap/js/bootstrap-select.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/jquery.cookie/jquery.cookie.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript" src="/assets/pos/js/quagga.js"></script>
        <script type="text/javascript" src="/assets/pos/js/front.js"></script>
        <link rel="stylesheet" href="/assets/pos/style.css">
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
        <style>
            .payment-optisons button{
                font-size:19px;
                padding:13px;
            }
        </style>
    </head>
    <body>
        <div id="loader-area">
            <div id="loader">
                <div class="divider" aria-hidden="true"></div>
                <p class="loading-text" aria-label="Loading">
                    <span class="letter" aria-hidden="true">L</span>
                    <span class="letter" aria-hidden="true">o</span>
                    <span class="letter" aria-hidden="true">a</span>
                    <span class="letter" aria-hidden="true">d</span>
                    <span class="letter" aria-hidden="true">i</span>
                    <span class="letter" aria-hidden="true">n</span>
                    <span class="letter" aria-hidden="true">g</span>
                </p>
            </div>
        </div>
        <style>
            @media (min-width: 576px){
                .modal-dialog {
                    max-width: 90vw;
                }
            }
            .dataTables_filter{
                width:100%;
            }
            .dataTables_filter label{
                width:100%;
            }
            .dataTables_filter label input{
                max-width:200px;
                display:inline;
            }
            table td{
                overflow: hidden;
            }
            #camera-area video, #camera-area canvas{
                width:100%;
            }
            #printable{
                display:none;
            }
            @media print{
                #printable{
                    display:block;
                }
            }
        </style>

        @yield('topbar')

        @yield('content')

        <script src="/assets/pos/js/pos-general-functions.js"></script>
        <script src="/assets/pos/js/pos-product-functions.js"></script>
        <script src="/assets/pos/js/pos.js"></script>
        <script src="/assets/pos/js/pos-shortcuts.js"></script>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE&callback=initAutocomplete&libraries=places&v=weekly"></script>

        <script src="/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>

        @yield('extra-scripts')


    </body>
    <div id="printable">
    </div>
</html>

            