function customPlugin(editor) {
    //slider
    editor.BlockManager.add('slider', {
        category: 'Carousel',
        label: '<h1><i class="fa fa-sliders fa-lg" style="color:#b9a5a6;"></i></h1> Boootstrap Slider',
        content: '<div id="myCarousel" class="carousel slide" data-ride="carousel"> <ul class="carousel-indicators"> <li data-target="#myCarousel" data-slide-to="0" class="active"></li><li data-target="#myCarousel" data-slide-to="1"></li><li data-target="#myCarousel" data-slide-to="2"></li></ul> <div class="carousel-inner"> <div class="carousel-item active"> <img style="width:100%;height:auto;" src="https://www.w3schools.com/bootstrap4/la.jpg" alt="Los Angeles" width="1100" height="500"> </div><div class="carousel-item"> <img style="width:100%;height:auto;" src="https://www.w3schools.com/bootstrap4/chicago.jpg" alt="Chicago" width="1100" height="500"> </div><div class="carousel-item"> <img style="width:100%;height:auto;" src="https://www.w3schools.com/bootstrap4/ny.jpg" alt="New York" width="1100" height="500"> </div></div><a class="carousel-control-prev" href="#myCarousel" data-slide="prev"> <span class="carousel-control-prev-icon"></span> </a> <a class="carousel-control-next" href="#myCarousel" data-slide="next"> <span class="carousel-control-next-icon"></span> </a></div>'
    });
    //Auto Modal
    editor.BlockManager.add('button-modal', {
        category: 'Modal',
        label: '<h1><i class="fa fa-inbox fa-lg" style="color:#b9a5a6;"></i></h1> Button Modal',
        content: '<h2>Modal Example</h2> <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal"> Open modal </button> <div class="modal" id="myModal"> <div class="modal-dialog"> <div class="modal-content"> <div class="modal-header"> <h4 class="modal-title">Modal Heading</h4> <button type="button" class="close" data-dismiss="modal">&times;</button> </div><div class="modal-body"> Modal body.. </div><div class="modal-footer"> <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> </div></div></div></div>'
    });

    //Auto Modal
    editor.BlockManager.add('spacer', {
        category: 'Spacer',
        label: '<h1><i class="fa fa-inbox fa-lg" style="color:#b9a5a6;"></i></h1> Spacer',
        content: '<div style="height:35px;"></div>'
    });


    //Auto Modal
    editor.BlockManager.add('custom-form', {
        category: 'Forms',
        label: '<h1><i class="fa fa-inbox fa-lg" style="color:#b9a5a6;"></i></h1> Custom Form',
        content: '<form action="#" method="GET"> <div class="login-form"> <h4 class="login-title">Login</h4> <div class="row"> <div class="col-md-12 col-12 mb-20"> <label>Email Address or Username<span class="text-danger">*</span></label> <input class="mb-0" name="email_username" type="text" placeholder="Enter your Email Address or Username"> </div><div class="col-12 mb-20"> <label>Password<span class="text-danger">*</span></label> <input class="mb-0" name="password" type="password" placeholder="Password"> </div><div class="col-md-8"> <div class="check-box d-inline-block ml-0 ml-md-2 mt-10"> <a href="#">Forgot Password?</a> </div></div><div class="col-md-4 mt-10 mb-20 text-left text-md-right"> <a href="#">Create an account</a> </div><div class="col-md-12"> <button class="register-button mt-0">Login</button> </div></div></div></form>'
    });
}


function customFullPlugin(editor) {

    editor.BlockManager.add('team-member', {
        category: 'Readymade Blocks',
        label: '<h1><i class="fa fa-sliders fa-lg" style="color:#b9a5a6;"></i></h1> Team Members',
        content: '<div class="team-area pt-60 pt-sm-44"> <div class="container"> <div class="row"> <div class="col-12"> <div class="li-section-title capitalize mb-25"> <h2><span>our team</span></h2> </div></div></div><div class="row"> <div class="col-lg-3 col-md-6 col-sm-6"> <div class="team-member mb-60 mb-sm-30 mb-xs-30"> <div class="team-thumb"> <img src="assets/images/team/1.png" alt="Our Team Member"> </div><div class="team-content text-center"> <h3>Jonathan Scott</h3> <p>IT Expert</p><a href="#">info@example.com</a> <div class="team-social"> <a href="#"><i class="fa fa-facebook"></i></a> <a href="#"><i class="fa fa-twitter"></i></a> <a href="#"><i class="fa fa-linkedin"></i></a> <a href="#"><i class="fa fa-google-plus"></i></a> </div></div></div></div><div class="col-lg-3 col-md-6 col-sm-6"> <div class="team-member mb-60 mb-sm-30 mb-xs-30"> <div class="team-thumb"> <img src="assets/images/team/2.png" alt="Our Team Member"> </div><div class="team-content text-center"> <h3>Oliver Bastin</h3> <p>Web Designer</p><a href="#">info@example.com</a> <div class="team-social"> <a href="#"><i class="fa fa-facebook"></i></a> <a href="#"><i class="fa fa-twitter"></i></a> <a href="#"><i class="fa fa-linkedin"></i></a> <a href="#"><i class="fa fa-google-plus"></i></a> </div></div></div></div><div class="col-lg-3 col-md-6 col-sm-6"> <div class="team-member mb-30 mb-sm-60"> <div class="team-thumb"> <img src="assets/images/team/3.png" alt="Our Team Member"> </div><div class="team-content text-center"> <h3>Erik Jonson</h3> <p>Web Developer</p><a href="#">info@example.com</a> <div class="team-social"> <a href="#"><i class="fa fa-facebook"></i></a> <a href="#"><i class="fa fa-twitter"></i></a> <a href="#"><i class="fa fa-linkedin"></i></a> <a href="#"><i class="fa fa-google-plus"></i></a> </div></div></div></div><div class="col-lg-3 col-md-6 col-sm-6"> <div class="team-member mb-30 mb-sm-60 mb-xs-60"> <div class="team-thumb"> <img src="assets/images/team/4.png" alt="Our Team Member"> </div><div class="team-content text-center"> <h3>Maria Mandy</h3> <p>Marketing officer</p><a href="#">info@example.com</a> <div class="team-social"> <a href="#"><i class="fa fa-facebook"></i></a> <a href="#"><i class="fa fa-twitter"></i></a> <a href="#"><i class="fa fa-linkedin"></i></a> <a href="#"><i class="fa fa-google-plus"></i></a> </div></div></div></div></div></div></div>'
    });

    editor.DomComponents.addType('custom-map', {
        model: {
            defaults: {
                tagName: 'div',
                content: '<div id="google-map"</div>',
                droppable: false,
                attributes: { // Default attributes
                    id: 'google-map',
                },
                script: 'google.maps.event.addDomListener(window,"load",init);function init(){var mapOptions={mapId:"5759afe754ed245a",zoom:16,scrollwheel:!1,center:new google.maps.LatLng(51.49863608483553,-0.05940236684282266),};var mapElement=document.getElementById("google-map");var map=new google.maps.Map(mapElement,mapOptions);var marker=new google.maps.Marker({position:new google.maps.LatLng(51.49863608483553,-0.05940236684282266),map:map,title:"Southwark Cycles 234 Jamaica Road London SE16 4BD", animation:google.maps.Animation.BOUNCE,icon:"/assets/frontend/themes/plain-yellow/images/map-marker.png"})}'
                    // traits: [
                    //     'name',
                    //     'placeholder',
                    //     { type: 'checkbox', name: 'required' },
                    // ],


            }
        }
    })

    editor.Blocks.add('Custom Map', {
        label: '<h1><i class="fa fa-sliders fa-lg" style="color:#b9a5a6;"></i></h1> Custom Map',
        category: 'Readymade Blocks',
        content: { type: 'custom-map' },
    });
}


function initiate_editor(container, token, data = '') {

    var editor = grapesjs.init({
        container: container,
        fromElement: true,
        width: 'auto',
        storageManager: {
            autosave: false,
            type: 'remote',
            stepsBeforeSave: 0,
            //urlStore: '{{route("page.custom.builder")}}',
            //urlLoad: 'http://endpoint/load-template/some-id-123',
            params: { _token: token },
        },
        plugins: [
            // 'gjs-preset-webpage',
            // 'grapesjs-plugin-toolbox',

            "customPlugin",
            'grapesjs-blocks-bootstrap4',
            'customFullPlugin',
            'gjs-plugin-ckeditor',
            'gjs-social',
            'grapesjs-table'

            // 'grapesjs-plugin-carousel',
            // 'grapesjs-swiper-slider'
        ],
        pluginsOpts: {
            // 'gjs-preset-webpage': {},
            // 'grapesjs-plugin-toolbox': {},
            "customPlugin": {},
            'grapesjs-blocks-bootstrap4': {
                blocks: {
                    // ...
                },
                blockCategories: {
                    // ...
                },
                labels: {
                    // ...
                },
                // ...
            },
            'customFullPlugin': {},
            'gjs-plugin-ckeditor': {},
            'gjs-social': {},
            'grapesjs-table': {}


            // 'grapesjs-plugin-carousel': {},
            // 'grapesjs-swiper-slider':{}
        },
        canvas: {
            styles: [
                'https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css',
                '/assets/frontend/themes/plain-yellow/css/font-awesome.min.css',
                '/assets/frontend/themes/plain-yellow/css/material-design-iconic-font.min.css',
                '/assets/frontend/themes/plain-yellow/css/fontawesome-stars.css',
                '/assets/frontend/themes/plain-yellow/css/owl.carousel.min.css',
                '/assets/frontend/themes/plain-yellow/css/jquery-ui.min.css',
                '/assets/frontend/themes/plain-yellow/css/venobox.css',
                '/assets/frontend/themes/plain-yellow/css/nice-select.css',
                '/assets/frontend/themes/plain-yellow/css/helper.css',
                '/assets/frontend/themes/plain-yellow/style.css',
                '/assets/frontend/themes/plain-yellow/css/responsive.css'
            ],
            scripts: [
                'https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js',
                'https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js',
                '/assets/frontend/themes/plain-yellow/js/vendor/modernizr-2.8.3.min.js',
                '/assets/frontend/themes/plain-yellow/js/jquery.nice-select.min.js',
                '/assets/frontend/themes/plain-yellow/js/scrollUp.min.js',
                '/assets/libs/select2/js/select2.min.js',
                '/assets/frontend/themes/plain-yellow/js/js.js',
                'https://maps.google.com/maps/api/js?&amp;libraries=geometry&amp;v=3.22&amp;key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE',
                'https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js'

            ],
        }
    });


    $(document).ready(function() {
        $('#pagebuilder .gjs-pn-options .gjs-pn-buttons').append('<span class="gjs-pn-btn fa fa-save" id="save-page"></span>');
        $('.gjs-pn-options .gjs-pn-buttons').append('<span class="gjs-pn-btn fa fa-gear" id="page-settings"></span>');
        $('#pagebuilder .gjs-pn-options .gjs-pn-buttons').append('<a class="gjs-pn-btn" href="/admin/pages">All Pages</a>');
        $('#newsletter .gjs-pn-options .gjs-pn-buttons').append('<span class="gjs-pn-btn fa fa-save" id="send-email"></span>');
    });

    $(document).on('click', '#page-settings', function() {
        $('.page-settings').addClass('page-settings-open')
    });

    $(document).on('click', '.close-settings', function() {
        if ($('.page-settings').hasClass('page-settings-open')) {
            $('.page-settings').removeClass('page-settings-open')
        }
    });

    $(document).on('keydown', function(event) {
        if (event.key == "Escape") {
            if ($('.page-settings').hasClass('page-settings-open')) {
                $('.page-settings').removeClass('page-settings-open')
            }
        }
    });

    return editor;

}