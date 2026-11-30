@if ($paginator->hasPages())
<div class="paginatoin-area">
    <div class="row">
        <div class="col-lg-6 col-md-6 pt-xs-15">
            <p>Page {{$paginator->currentPage()}} of {{count($elements[0])}}</p>
        </div>
        <div class="col-lg-6 col-md-6">
            <ul class="pagination-box pt-xs-20 pb-xs-15">
                @if ($paginator->onFirstPage())
                @else
                    <li><a href="{{ $paginator->previousPageUrl() }}" class="Previous"><i class="fa fa-chevron-left"></i> Previous</a></li>
                @endif

                @foreach ($elements as $element)                    
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="active"><a href="#">{{ $page }}</a></li>
                            @else
                                <li class=""><a href="{{$url}}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <li><a href="{{ $paginator->nextPageUrl() }}" class="Next"> Next <i class="fa fa-chevron-right"></i></a></li>
                @else

                @endif
                

            </ul>
        </div>
    </div>
</div>

@endif