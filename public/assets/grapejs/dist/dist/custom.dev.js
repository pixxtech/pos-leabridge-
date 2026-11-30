"use strict";

function customPlugin(editor) {
  //slider
  editor.BlockManager.add('slider', {
    category: 'Carousel',
    label: '<h1><i class="fa fa-sliders fa-lg" style="color:#b9a5a6;"></i></h1> Boootstrap Slider',
    content: '<div id="myCarousel" class="carousel slide" data-ride="carousel"> <ul class="carousel-indicators"> <li data-target="#myCarousel" data-slide-to="0" class="active"></li><li data-target="#myCarousel" data-slide-to="1"></li><li data-target="#myCarousel" data-slide-to="2"></li></ul> <div class="carousel-inner"> <div class="carousel-item active"> <img style="width:100%;height:auto;" src="https://www.w3schools.com/bootstrap4/la.jpg" alt="Los Angeles" width="1100" height="500"> </div><div class="carousel-item"> <img style="width:100%;height:auto;" src="https://www.w3schools.com/bootstrap4/chicago.jpg" alt="Chicago" width="1100" height="500"> </div><div class="carousel-item"> <img style="width:100%;height:auto;" src="https://www.w3schools.com/bootstrap4/ny.jpg" alt="New York" width="1100" height="500"> </div></div><a class="carousel-control-prev" href="#myCarousel" data-slide="prev"> <span class="carousel-control-prev-icon"></span> </a> <a class="carousel-control-next" href="#myCarousel" data-slide="next"> <span class="carousel-control-next-icon"></span> </a></div>'
  }); //Auto Modal

  editor.BlockManager.add('button-modal', {
    category: 'Modal',
    label: '<h1><i class="fa fa-inbox fa-lg" style="color:#b9a5a6;"></i></h1> Button Modal',
    content: '<h2>Modal Example</h2> <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal"> Open modal </button> <div class="modal" id="myModal"> <div class="modal-dialog"> <div class="modal-content"> <div class="modal-header"> <h4 class="modal-title">Modal Heading</h4> <button type="button" class="close" data-dismiss="modal">&times;</button> </div><div class="modal-body"> Modal body.. </div><div class="modal-footer"> <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> </div></div></div></div>'
  }); //Auto Modal

  editor.BlockManager.add('spacer', {
    category: 'Spacer',
    label: '<h1><i class="fa fa-inbox fa-lg" style="color:#b9a5a6;"></i></h1> Spacer',
    content: '<div style="height:35px;"></div>'
  }); //Auto Modal

  editor.BlockManager.add('custom-form', {
    category: 'Forms',
    label: '<h1><i class="fa fa-inbox fa-lg" style="color:#b9a5a6;"></i></h1> Custom Form',
    content: '<form action="#" method="GET"> <div class="login-form"> <h4 class="login-title">Login</h4> <div class="row"> <div class="col-md-12 col-12 mb-20"> <label>Email Address or Username<span class="text-danger">*</span></label> <input class="mb-0" name="email_username" type="text" placeholder="Enter your Email Address or Username"> </div><div class="col-12 mb-20"> <label>Password<span class="text-danger">*</span></label> <input class="mb-0" name="password" type="password" placeholder="Password"> </div><div class="col-md-8"> <div class="check-box d-inline-block ml-0 ml-md-2 mt-10"> <a href="#">Forgot Password?</a> </div></div><div class="col-md-4 mt-10 mb-20 text-left text-md-right"> <a href="#">Create an account</a> </div><div class="col-md-12"> <button class="register-button mt-0">Login</button> </div></div></div></form>'
  });
}