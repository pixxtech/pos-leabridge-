@extends('admin.app')
@section('title', 'Customer Registration Form')

@section('content')
<style>
    footer{
        display:none;
    }
    .qrcode-link{
        position:relative;
        width:210mm;
        height:297mm;
        overflow:hidden;
        background-image:url("{{URL::to('/').'/storage/general/scan-to-register.png'}}");
        background-size:100% 100%;
    }
    #qrcode{
        position:absolute;
        top:50%;
        left:50%;
        transform: translate(-50%, -50%);
        width:65mm;
        height:65mm;
        background:#eee;
    }
    #qrcode *{
        max-width:100%;
    }
</style>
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
        </div>
    </div>
    <div class="qrcode-link">
        <div id="qrcode"></div>
    </div>


@endsection



@section('extra-scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/barcodes/JsBarcode.code39.min.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.js" integrity="sha512-is1ls2rgwpFZyixqKFEExPHVUUL+pPkBEPw47s/6NDQ4n1m6T/ySeDW3p54jp45z2EJ0RSOgilqee1WhtelXfA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
<script>
    $(document).ready(function(){
    var qrcode = new QRCode(document.getElementById("qrcode"), {
        text: "{{route('customer.interface')}}?warehouse={{$warehouse['id']}}",
        //width: 128,
        //height: 128,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
});
</script>
@endsection
