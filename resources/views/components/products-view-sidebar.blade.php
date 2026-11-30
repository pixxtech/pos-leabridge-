<?php
    use App\Models\Category;
?>
<div class="col-xl-3 col-lg-4">
    <div class="card">
        <div class="card-header bg-transparent border-bottom">
            <h5 class="mb-0">Filters</h5> </div>
        <div class="p-4">
            <h5 class="font-size-14 mb-3">Categories</h5>
            @foreach ($parent_categories as $pc)
                
            <div class="custom-accordion">
                @if(Category::get_child_count($pc->category_id) > 0)
                    <a class="text-body fw-semibold pb-2 d-block" data-bs-toggle="collapse" href="#categories-{{$pc->category_id}}" role="button" aria-expanded="false" aria-controls="categories-{{$pc->category_id}}">
                        <i class="mdi mdi-chevron-up accor-down-icon text-primary me-1"></i> {{$pc->category_name}} 
                    </a>
                    @php 
                        $childs = Category::get_child_categories($pc->category_id);
                    @endphp
                    <div class="collapse show" id="categories-{{$pc->category_id}}">
                        <div class="card p-2 border shadow-none">
                            <ul class="list-unstyled categories-list mb-0">
                                @foreach ($childs as $child)
                                    <li><a href="{{route('cat.view.product', $child->category_id)}}"><i class="mdi mdi-circle-medium me-1"></i> {{$child->category_name}}</a></li>    
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @else
                <a class="text-body fw-semibold pb-2 d-block active" href="{{route('cat.view.product', $pc->category_id)}}" aria-expanded="true">
                    <i class="mdi mdi-chevron-up accor-down-icon text-primary me-1"></i> {{$pc->category_name}} 
                </a>
                @endif
            </div>
            
            @endforeach

        </div>


        <div class="p-4 border-top">
            <div>
                <h5 class="font-size-14 mb-3">Brands</h5>
                @foreach ($brands as $brand)
                    <div class="mt-2">
                        <a href="{{route('brand.view.product', $brand->id)}}">{{$brand->brand_name}}</a>
                    </div>

                @endforeach
            </div>
        </div>


        {{-- <div class="custom-accordion">
            <div class="p-4 border-top">
                <div>
                    <h5 class="font-size-14 mb-0"><a href="#filtersizes-collapse" class="text-dark d-block" data-bs-toggle="collapse">Sizes <i class="mdi mdi-chevron-up float-end accor-down-icon"></i></a></h5>
                    <div class="collapse show" id="filtersizes-collapse">
                        <div class="mt-4">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h5 class="font-size-15 mb-0">Select Sizes</h5> </div>
                                <div class="w-xs">
                                    <select class="form-select">
                                        <option value="1">3</option>
                                        <option value="2">4</option>
                                        <option value="3">5</option>
                                        <option value="4">6</option>
                                        <option value="5" selected>7</option>
                                        <option value="6">8</option>
                                        <option value="7">9</option>
                                        <option value="8">10</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 border-top">
                <div>
                    <h5 class="font-size-14 mb-0"><a href="#filterprodductcolor-collapse" class="text-dark d-block" data-bs-toggle="collapse">Colors <i class="mdi mdi-chevron-up float-end accor-down-icon"></i></a></h5>
                    <div class="collapse show" id="filterprodductcolor-collapse">
                        <div class="mt-4">
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="productcolorCheck1">
                                <label class="form-check-label" for="productcolorCheck1"><i class="mdi mdi-circle text-dark mx-1"></i> Black</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="productcolorCheck2">
                                <label class="form-check-label" for="productcolorCheck2"><i class="mdi mdi-circle text-light mx-1"></i> White</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="productcolorCheck3">
                                <label class="form-check-label" for="productcolorCheck3"><i class="mdi mdi-circle text-secondary mx-1"></i> Gray</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="productcolorCheck4">
                                <label class="form-check-label" for="productcolorCheck4"><i class="mdi mdi-circle text-primary mx-1"></i> Blue</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="productcolorCheck5">
                                <label class="form-check-label" for="productcolorCheck5"><i class="mdi mdi-circle text-success mx-1"></i> Green</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="productcolorCheck6">
                                <label class="form-check-label" for="productcolorCheck6"><i class="mdi mdi-circle text-danger mx-1"></i> Red</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="productcolorCheck7">
                                <label class="form-check-label" for="productcolorCheck7"><i class="mdi mdi-circle text-warning mx-1"></i> Yellow</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="productcolorCheck8">
                                <label class="form-check-label" for="productcolorCheck8"><i class="mdi mdi-circle text-purple mx-1"></i> Purple</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 border-top">
                <div>
                    <h5 class="font-size-14 mb-0"><a href="#filterproduct-color-collapse" class="text-dark d-block" data-bs-toggle="collapse">Customer Rating <i class="mdi mdi-chevron-up float-end accor-down-icon"></i></a></h5>
                    <div class="collapse show" id="filterproduct-color-collapse">
                        <div class="mt-4">
                            <div class="form-check mt-2">
                                <input type="radio" id="productratingRadio1" name="productratingRadio1" class="form-check-input">
                                <label class="form-check-label" for="productratingRadio1">4 <i class="mdi mdi-star text-warning"></i> & Above</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="radio" id="productratingRadio2" name="productratingRadio1" class="form-check-input">
                                <label class="form-check-label" for="productratingRadio2">3 <i class="mdi mdi-star text-warning"></i> & Above</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="radio" id="productratingRadio3" name="productratingRadio1" class="form-check-input">
                                <label class="form-check-label" for="productratingRadio3">2 <i class="mdi mdi-star text-warning"></i> & Above</label>
                            </div>
                            <div class="form-check mt-2">
                                <input type="radio" id="productratingRadio4" name="productratingRadio1" class="form-check-input">
                                <label class="form-check-label" for="productratingRadio4">1 <i class="mdi mdi-star text-warning"></i></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 border-top">
                <div>
                    <h5 class="font-size-14 mb-0"><a href="#filterproduct-discount-collapse" class="collapsed text-dark d-block" data-bs-toggle="collapse">Discount <i class="mdi mdi-chevron-up float-end accor-down-icon"></i></a></h5>
                    <div class="collapse" id="filterproduct-discount-collapse">
                        <div class="mt-4">
                            <div class="custom-control custom-radio mt-2">
                                <input type="radio" id="productdiscountRadio1" name="productdiscountRadio" class="custom-control-input">
                                <label class="custom-control-label" for="productdiscountRadio1">50% or more</label>
                            </div>
                            <div class="custom-control custom-radio mt-2">
                                <input type="radio" id="productdiscountRadio2" name="productdiscountRadio" class="custom-control-input">
                                <label class="custom-control-label" for="productdiscountRadio2">40% or more</label>
                            </div>
                            <div class="custom-control custom-radio mt-2">
                                <input type="radio" id="productdiscountRadio3" name="productdiscountRadio" class="custom-control-input">
                                <label class="custom-control-label" for="productdiscountRadio3">30% or more</label>
                            </div>
                            <div class="custom-control custom-radio mt-2">
                                <input type="radio" id="productdiscountRadio4" name="productdiscountRadio" class="custom-control-input">
                                <label class="custom-control-label" for="productdiscountRadio4">20% or more</label>
                            </div>
                            <div class="custom-control custom-radio mt-2">
                                <input type="radio" id="productdiscountRadio5" name="productdiscountRadio" class="custom-control-input">
                                <label class="custom-control-label" for="productdiscountRadio5">10% or more</label>
                            </div>
                            <div class="custom-control custom-radio mt-2">
                                <input type="radio" id="productdiscountRadio6" name="productdiscountRadio" class="custom-control-input">
                                <label class="custom-control-label" for="productdiscountRadio6">Less than 10%</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
</div>