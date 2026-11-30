<div class="top-bar text-center">
    <div class="row">
        <a class="col top-columns sales-panel pt-2 pb-2" href="{{route('pos')}}2">
            Sales Panel
        </a>
        <a class="col top-columns workshop-panel pt-2 pb-2" href="{{route('pos.workshop')}}">
            Workshop
        </a>
        <a class="col top-columns deposit-panel pt-2 pb-2" href="{{route('pos.deposits')}}">                
            Deposits
        </a>
        <a class="col top-columns inventory-panel pt-2 pb-2" href="{{route('pos.inventory')}}">
            Inventory
        </a>
    </div>
</div>
 
<style>
    div.pos-page{
        margin-top:50px;
    }
    .top-bar .top-columns{
        border-right:3px solid #fff;
        color: #000;
        font-size: 21px;
        background: #ccc;
    }
    .top-bar .top-columns:last-child{
        border-right:none;
    }
    .top-bar .top-columns:hover{
        background:burlywood!important;
    }
    .{{$active}}-panel{
        background:burlywood!important;
    }
    
</style>