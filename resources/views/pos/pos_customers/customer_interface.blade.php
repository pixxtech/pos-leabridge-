@extends('admin.app')
@section('title', 'Customer Registration Form')

@section('content')
<style>
@media (min-width:990px){
    .app-interface{
        margin:30px 0;
    }
}

@media (max-width:989px){
    .app-interface{
        border-radius:0px!important;
    }
}

    .box-shadow{
        box-shadow: 0px 6px 20px 3px #ccc;
        border-radius:20px;
    }
    body{
        font-size:18px;
        background: #dbe4f3;
    }
    footer{
        display:none;
    }
    #layout-wrapper{
        display:flex;
        align-items:center;
        justify-content: center;
    }
    .app-interface{
        width:380px;
        max-width:100%;
        position:relative;
        overflow-x:hidden;
        background:#f3f8fe;
    }
    .step{
        max-width:380px;
        width:100%;
        min-height:100vh;
        background:#f3f8fe;
        position:absolute;
        padding:20px;
        left:-200%;
        top:0;
        z-index:1;
        transition:all 0.3s linear;
        opacity:0;
    }
    .step.active{
        position:relative;
        left:0;
        z-index:2;
        opacity:1;
    }
    img{
        max-width:100%;
    }
    .p-abs{
        position:absolute;
        transform: translate(-50%, -50%);
    }

    .p-abs-center{
        left:50%;
    }


    .step .btn-block{
        width:100%;
        border-radius:20px;
        background-color:#3e4685;
        border-color: #3e4685;
        padding:10px 0;
        color:#fff;
    }

    .step-1 .app-logo img{
        width:200px;
        margin-top: 130px;
        margin-bottom: 80px;
    }

    .step-1 .app-data{
    }

@media (max-height:360px){
    .step-1 .app-logo img{
        margin-top: 30px;
        margin-bottom: 40px;
    }
}

@media (min-height:361px) and (max-height:480px){
    .step-1 .app-logo img{
        margin-top: 50px;
        margin-bottom: 50px;
    }
}

label {
  position: relative;
  display: block;
}
label input, label select {
  border: none;
  padding: 20px;
  width: 100%;
  border-radius:20px;
  font-size: 18px;
  outline: none;
  transition: all 0.2s ease-in-out;
}
label input::-moz-placeholder, label select::-moz-placeholder {
  -moz-transition: all 0.2s ease-in-out;
  transition: all 0.2s ease-in-out;
  color: #999;
  font: 18px Helvetica, Arial, sans-serif;
}
label input:-ms-input-placeholder, label select:-ms-input-placeholder {
  -ms-transition: all 0.2s ease-in-out;
  transition: all 0.2s ease-in-out;
  color: #999;
  font: 18px Helvetica, Arial, sans-serif;
}
label input::placeholder, label select::placeholder {
  transition: all 0.2s ease-in-out;
  color: #999;
  font: 18px Helvetica, Arial, sans-serif;
}
label input:focus, label input.populated, label select:focus, label select.populated {
  padding-top: 28px;
  padding-bottom: 12px;
}
label input:focus::-moz-placeholder, label input.populated::-moz-placeholder, label select:focus::-moz-placeholder, label select.populated::-moz-placeholder {
  color: transparent;
}
label input:focus:-ms-input-placeholder, label input.populated:-ms-input-placeholder, label select:focus:-ms-input-placeholder, label select.populated:-ms-input-placeholder {
  color: transparent;
}
label input:focus::placeholder, label input.populated::placeholder, label select:focus::placeholder, label select.populated::placeholder {
  color: transparent;
}
label input:focus + span, label input.populated + span, label select:focus + span, label select.populated + span {
  opacity: 1;
  top: 10px;
}
label span {
  color: #3e4685;
  font: 13px Helvetica, Arial, sans-serif;
  position: absolute;
  top: 0px;
  left: 20px;
  opacity: 0;
  transition: all 0.2s ease-in-out;
}

.step-2 .app-heading{
    text-align:center;
}
.step-2 .app-service{
    background:#fff;
    font-size:22px;
    cursor:pointer;
}
.step-2 .app-service span.fa{
    display:inline-block;
    background:#e5e8f7;
    padding:32px;
    margin-left:20px;
    margin-right:12px;
    border-radius:20px;
    font-size:22px;
}

label.form-check-label{
    display:inline-block;
    width: 280px;
    margin-left: 10px;
}
input.error{
    border:1px solid red;
}
label.error{
    display:none!important;
}

#loader-area{
    background:rgba(255,255,255,0.7);
    display:flex;
    align-items:center;
    justify-content: center;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    z-index:9999;
}

.lds-roller {
  display: inline-block;
  position: relative;
  width: 80px;
  height: 80px;
}
.lds-roller div {
  animation: lds-roller 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
  transform-origin: 40px 40px;
}
.lds-roller div:after {
  content: " ";
  display: block;
  position: absolute;
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #3e4685;
  margin: -4px 0 0 -4px;
}
.lds-roller div:nth-child(1) {
  animation-delay: -0.036s;
}
.lds-roller div:nth-child(1):after {
  top: 63px;
  left: 63px;
}
.lds-roller div:nth-child(2) {
  animation-delay: -0.072s;
}
.lds-roller div:nth-child(2):after {
  top: 68px;
  left: 56px;
}
.lds-roller div:nth-child(3) {
  animation-delay: -0.108s;
}
.lds-roller div:nth-child(3):after {
  top: 71px;
  left: 48px;
}
.lds-roller div:nth-child(4) {
  animation-delay: -0.144s;
}
.lds-roller div:nth-child(4):after {
  top: 72px;
  left: 40px;
}
.lds-roller div:nth-child(5) {
  animation-delay: -0.18s;
}
.lds-roller div:nth-child(5):after {
  top: 71px;
  left: 32px;
}
.lds-roller div:nth-child(6) {
  animation-delay: -0.216s;
}
.lds-roller div:nth-child(6):after {
  top: 68px;
  left: 24px;
}
.lds-roller div:nth-child(7) {
  animation-delay: -0.252s;
}
.lds-roller div:nth-child(7):after {
  top: 63px;
  left: 17px;
}
.lds-roller div:nth-child(8) {
  animation-delay: -0.288s;
}
.lds-roller div:nth-child(8):after {
  top: 56px;
  left: 12px;
}
@keyframes lds-roller {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

</style>

<div id="loader-area">
    <div class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
</div>
<div class="app-interface box-shadow">
    <input type="hidden" id='warehouse' value='{{$warehouse['id']}}'>
    @if (empty($email))
        <div class="step step-1 active">
    @else
        <div class="step step-1">
    @endif

        <div class="app-logo text-center">
            <img src="/storage/{{$warehouse['warehouse_image']}}">
        </div>
        <div class="app-data">
            <label>
                <input class="box-shadow" type="email" placeholder="Enter your Email Address" id="email" autocomplete="off" value="{{(!empty($email) ? $email : '')}}">
                <span>Enter your Email Address</span>
            </label>
            <button class="btn btn-default btn-block mt-4 mb-4 check-email" data-step="2">Next</button>
        </div>
    </div>
    @if (!empty($email))
        <div class="step step-2 active">
    @else
        <div class="step step-2">
    @endif
        <div class="app-heading mt-4">
            <h3>What would you like to do?</h3>
        </div>
        <div class="app-data mt-5">
        <div class="app-service box-shadow mb-4 pb-3 pt-3 pl-3 pr-3" data-form="service"><span class="btn btn-default fa fa-bicycle"></span> Purchase a Bike</div>
            <div class="app-service box-shadow mb-4 pb-3 pt-3 pl-3 pr-3" data-form="service"><span class="btn btn-default fa fa-wrench"></span> Book a Service</div>
            <div class="app-service box-shadow mb-4 pb-3 pt-3 pl-3 pr-3" data-form="cash-purchase"><span class="btn btn-default fa fa-bicycle"></span> Sell a Bike</div>
            <div class="app-service box-shadow mb-4 pb-3 pt-3 pl-3 pr-3" data-form="partex"><span class="btn btn-default fa fa-recycle"></span> PartEx</div>
        </div>
        <button class="btn btn-default btn-block mt-4 mb-4 change-step" data-step="1">Go Back</button>
    </div>
    <div class="step step-3">
        <button class="btn btn-default btn-block mb-4 change-step" data-step="2">Go Back</button>
        <div class="app-data">

        </div>
    </div>
    <div class="step step-4">
        <div class="app-data">

            <div class="alert result mt-3" style="display:none;">
            </div>
            <div class="token-id text-center text-danger mt-3" style="display:none;">
                <div>Your Transaction Number is</div>
                <span class='token' style="font-size:3rem">1</span>
                <div class="alert alert-info">Remember to give this number to the biller</div>
            </div>

        </div>
        <button class="btn btn-default btn-block mt-4 mb-4 change-step" data-step="1">Start Again</button>
    </div>
</div>
@endsection



@section('extra-scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script>
    $(document).ajaxSend(function() {
        $('#loader-area').fadeIn(100);
    });
    $(document).ajaxComplete(function() {
        $('#loader-area').fadeOut(100);
    });

    function change_step(step = 1){
        $('.step').removeClass('active');
        $('.step-'+step).addClass('active');
    }
    toastr.options = {
        "debug": false,
        "positionClass": "toast-top-left",
        "onclick": null,
        "fadeIn": 300,
        "fadeOut": 1000,
        "timeOut": 5000,
        "extendedTimeOut": 1000
    }
    $(document).ready(function(){
        $('#loader-area').fadeOut(250);

        $(document).on('click', '.check-email', function(){
            var step = $(this).data('step');
            var check_email = $('#email').val();
            var testEmail = /^[A-Z0-9._%+-]+@([A-Z0-9-]+\.)+[A-Z]{2,4}$/i;
            if (!testEmail.test(check_email)){
                alert('Kindly enter a correct email to proceed.');
                return false;
            }
            change_step(step);
        });

        $(document).on('click', '.change-step', function(){
            var step = $(this).data('step');
            change_step(step);
        });

        $(document).on('click', '.app-service', function(){
            var form = $(this).data('form');
            var email = $('#email').val();
            var warehouse = $('#warehouse').val();

            $.ajax({
                url:'/pos/pos-customer/load-customer-form',
                data: {
                    form: form,
                    email: email,
                    warehouse: warehouse,
                },
                success:function(r){
                    console.log(r);
                    if(r.status == 'success'){
                        toastr.success(r.msg);
                        $('.step-3 .app-data').html(r.view);
                        change_step(3);
                    }

                    if(r.status == 'error'){
                        toastr.error(r.msg);
                        change_step(1);
                    }
                    if (r.status == 'already-register') {
                        change_step(4);
                        $('.step-4 .result').show().addClass('alert-info').html(r.msg);
                        $('.step-4 .token-id').hide();
                        return;
                    }
                },
                error:function(err){
                    console.log(err);
                    alert('Could not proceed with the registration. Please try again.');
                    change_step(1);
                }
            });
        });

        $(document).on('submit', '#customer_interface_form', function(e){

            if($('#customer_interface_form').valid()){
                var form = $('#customer_interface_form')[0];
                var data = new FormData(form);
                $.ajax({
                    url: '/pos/pos-customer/submit-load-form',
                    type: 'POST',
                    enctype: 'multipart/form-data',
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function(r) {
                        console.log(r)
                        change_step(4);
                        if (r.status == 'error') {
                            $('.step-4 .result').show().addClass('alert-danger').text(r.msg);
                            $('.step-4 .token-id').hide();
                            return;
                        }
                        if (r.status == 'success') {
                            toastr.success(r.msg);
                            if(r.type == 'service'){
                                $('.step-4 .result').hide();
                                $('.step-4 .token-id').hide();
                                $('.step-4 .result').html(r.token);
                                $('.step-4 .result').addClass('alert-success');
                                return;
                            }
                            $('.step-4 .result').hide();
                            $('.step-4 .token-id').show();
                            $('.step-4 .token-id .token').text(r.token);
                            return;
                        }
                    },
                    error: function(err) {
                        console.log(err)
                    }
                })
            }else{
                alert('There are some missing required fields');
            }
            e.preventDefault();
            return false;
        });
    });
</script>

@endsection
