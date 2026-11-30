@extends('pos.layout.app')
@section('title', 'Cash Register')

@section('content')
<div id="register">
    <div id="ticket">
        <div class="text-center mt-3 mb-3">
            <img src="/storage/{{$warehouse_details->warehouse_image}}" style="width:150px;" />
        </div>
        <h1>{{$warehouse_details->warehouse_name}}</h1>
        <table>
            <tbody id="entries">
            </tbody>
            <tfoot>
                <tr>
                    <th>Previous Till Balance</th>
                    <th id="total">{{$settings->currency.$last_closing_amount}}</th>
                </tr>
            </tfoot>
        </table>
    </div>
    <form id="entry" action="{{route('pos.open.register')}}">
        <input type="hidden" name="warehouse" value="{{$warehouse}}">
        <input type="hidden" name="biller_id" value="{{$biller_id}}">
        <input type="hidden" id="cash-total" name="opening_amount" value="{{$last_closing_amount}}">
        <input type="hidden" name="previous_closing_amount" value="{{$last_closing_amount}}">
        <input id="newEntry" class="cash-notes" data-amount="1" autofocus placeholder="How Much?" value="">
    </form>
    <div class="text-center mt-3 mb-3 alert-warning pt-2 pb-2">
        You can count the till if there is any difference. Enter the available amount.
    </div>
    <a class="btn btn-block bg-light-grey" href="{{route('admin.dashboard')}}">Go Back</a>
</div>
@endsection


@section('extra-scripts')
<style>
body {
  background: #EEE;
  font-family: sans-serif;
  font-size: 20px;
  margin: 3em;
  padding: 0;
}
#register {
  width: 20em;
  margin: auto;
}
#ticket {
  background: white;
  margin: 0 1em;
  padding: 1em;
  box-shadow: 0 0 5px rgba(0,0,0,.25);
}
#ticket h1 {
  text-align: center;
}
#ticket table {
  font-family: monospace;
  width: 100%;
  border-collapse: collapse;
}
#ticket td, #ticket th {
  padding: 5px;
}
#ticket th {
  text-align: left;
}
#ticket td, #ticket #total {
  text-align: right;
}
#ticket tfoot th {
  border-top: 1px solid black;
}

#entry {
  background: #333;
  padding: 12px;
  border-radius: 10px;
  box-shadow: 0 0 5px rgba(0,0,0,.25);
}
#entry input {
  width: 100%;
  padding: 10px;
  border: 1px solid black;
  text-align: right;
  font-family: sans-serif;
  font-size: 20px;
  box-shadow: inset 0 0 3px rgba(0,0,0,.5);
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
}
#entry input:focus {
  outline: none;
  border-color: rgba(255,255,255,.75);
} 
</style>
<script>
$('#newEntry').keyup(function(e){
    var amount = parseFloat($('#newEntry').val());
    console.log(amount);
    if(!isNaN(amount)){
        $('#cash-total').val(amount);
        if(e.which == 13){
            if(amount >= 0){
                $('#entry').submit();
            }
        }
    }else{
        e.preventDefault();
    }
    
    
});
</script>
@endsection