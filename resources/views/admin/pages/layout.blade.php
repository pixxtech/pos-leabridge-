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
        <title>@yield('title') | {{$settings->web_name}} | Admin Panel</title>
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        @if (!empty($settings->favicon))
           <link rel="shortcut icon" href="/storage/{{$settings->favicon}}"> 
        @else
            <link rel="shortcut icon" href="/assets/images/favicon.ico">
        @endif
        
        
        <link href="/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />        
        <link href="/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha256-eZrrJcwDc/3uDhsdt61sL2oOBY362qM3lon1gyExkL0=" crossorigin="anonymous" />
       
    </head>

    <style>
        .header{
            padding-top:20px;        
        }
        .header > span, .header > a{
            display: inline-block;
            height: 100%;
            padding: 0 10px;
            color: #b9a5a6;
            cursor: pointer;
    
        }
        .header .seperator{
            height:2px;
            margin-top: 15px;
            margin-bottom: 15px;
            background-color: #b9a5a6;
        }
        .header > span:hover, .header > a:hover{
            color: #d97aa6;
    
        }
        .header, .header input[type='text'], .header input[type='text']:focus, .header input[type='text']::placeholder, .header select{
            font-size:25px;
            color: #b9a5a6;
            background-color: #463a3c;
            border:0px !important;
            border-radius: 0px!important;
        }
        .header .close-settings{
            position: absolute;
            top:0;
            right:0;
        }
        .page-settings{
            padding:30px;
            position: fixed;
            width:100vw;
            top:-100vh;
            z-index:-1;
            height: 100vh;
            background-color: #463a3c;
            transition: all 0.3s linear;
        }
        .page-settings-open{
            top:0;
            z-index:9999;
        }
    </style>

    <body  data-sidebar="dark" {{--data-topbar="dark"--}} class="@yield('title') @yield("page-class")">
        @yield('settings')


        
            <div id="pagebuilder">
                @yield('content')
            </div>







<script src="/assets/libs/jquery/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="/assets/grapejs/js/lib/grapes.min.js"></script>
<link rel="stylesheet" href="/assets/grapejs/css/lib/grapes.min.css" />

<script src="/assets/grapejs/dist/grapesjs-blocks-bootstrap4.min.js"></script>




<script src="https://unpkg.com/grapesjs-plugin-toolbox"></script>
<link href="https://unpkg.com/grapesjs-plugin-toolbox/dist/grapesjs-plugin-toolbox.min.css" rel="stylesheet">




<script src="/assets/grapejs/dist/custom.js"></script>

<script src="/assets/grapejs/dist/grapesjs-social.js"></script>
<script src="/assets/grapejs/dist/grapesjs-table.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.9.2/ckeditor.js"></script>
<script src="/assets/grapejs/dist/grapes-editor.js"></script>
<link href="https://unpkg.com/grapick/dist/grapick.min.css" rel="stylesheet">


<script type="text/javascript">
    let content = '';
    const token = '{{csrf_token()}}';

    var editor = initiate_editor('#pagebuilder', token);

    $(document).on('click', '#save-page' ,function(){
        var title = $('#page-title').val();
        var warehouse = $('#warehouse').val();
        var for_main_menu, for_footer_menu;
        if($('#for_main_menu').prop('checked') == true){
            for_main_menu = 1;
        }else{
            for_main_menu = 0;
        }
        if($('#for_footer_menu').prop('checked') == true){
            for_footer_menu = 1;
        }else{
            for_footer_menu = 0;
        }
        var meta_title = $('#meta-title').val();
        var meta_keywords = $('#meta-keywords').val();
        var meta_description = $('#meta-description').val();
        if(title == ''){
            alert('Title cannot be empty');
            $('#page-title').focus();
            $(document).find('#page-settings').click();
            return;
        }

        if(warehouse == ''){
            alert('Kindy Select a Warehouse');
            $('#warehouse').focus();
            $(document).find('#page-settings').click();
            return;
        }
        
        editor.store(function(r){
            $.ajax({
                type: 'POST',
                async: false,
                dataType:"JSON",
                url: '{{route("page.create.custom")}}',
                data: {
                    _token: token,
                    page_id: '{{$page_id}}',
                    page_title: title,
                    warehouse: warehouse,
                    for_main_menu: for_main_menu,
                    for_footer_menu: for_footer_menu,
                    meta_title: meta_title,
                    meta_keywords: meta_keywords,
                    meta_description: meta_description,
                    page_details: r['gjs-html'],
                    page_styles: r['gjs-css'],
                },
                success: function(res){
                    console.log(res);
                    if(res.success != ''){
                        toastr.success(res.success);
                    }
                    if(res.error != ''){
                        toastr.error(res.error)
                    }
                },
                error: function(err){
                    console.log(err);
                }
            })
        });
    })
  </script>
    @yield('extra-scripts')
             
</body>
</html>