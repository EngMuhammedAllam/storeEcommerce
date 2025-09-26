@extends('front.layout')

@push('title')
{{ __('User Page') }}
@endpush

@push('styles')

<style>
    .quantity {
        display: flex;
        align-items: left;
        justify-content: center;
        padding: 0;
    }

    .quantity__minus,
    .quantity__plus {
        width: 22px;
        height: 23px;
        margin: 0;
        background: #dee0ee;
        text-decoration: none;
        text-align: center;
        line-height: 23px;
    }

    .quantity__minus:hover,
    .quantity__plus:hover {
        background: #575b71;
        color: #fff;
    }

    .quantity__minus {
        border-radius: 3px 0 0 3px;
    }

    .quantity__plus {
        border-radius: 0 3px 3px 0;
    }

    .quantity__input {
        width: 50px !important;
        height: 30px !important;
        margin: 0;
        padding: 0;
        text-align: center;
        border-top: 2px solid #dee0ee;
        border-bottom: 2px solid #dee0ee;
        border-left: 1px solid #dee0ee;
        border-right: 2px solid #dee0ee;
        background: #fff;
        color: #8184a1;
    }

    .quantity__minus:link,
    .quantity__plus:link {
        color: #8184a1;
        width: 30px !important;
        height: 30px !important;
    }

    .quantity__minus:visited,
    .quantity__plus:visited {
        color: #fff;
    }
</style>

@endpush

@section('content')

<!-- Banner Ends Here -->

<div class="featured-items py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-heading">
                    <div class="line-dec"></div>
                    <h1>{{ $category->name }}</h1>
                </div>
            </div>
            <div class="row container">
                @if (session('success'))
                <div class="alert alert-success btn-block" role="alert">
                    {{ session('success') }}
                </div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger btn-block" role="alert">
                    {{ session('error') }}
                </div>
                @endif
                <div class="owl-carousel owl-theme ">
                    @foreach ($products as $product)
                    <div class="col-3">
                        <a href="{{route('product.show', $product->id)}}">
                            <div class="featured-item float-right">
                                <img style="height: 300px; width: 200px" src="{{ asset("/images/products/$product->image")}}" alt="Item 1">
                                <h4>{{$product->name}}</h4>
                                <h6>{{$product->price}}</h6>
 
                                @if ($product->carts->sum('qty') == 0)
                                    <a href="{{ route('wishlist.add', $product->id)}}" class="btn btn-danger addToWishlist" data-product-id="{{ $product->id }}">
                                        <i class="fa fa-heart"></i>
                                    </a>
                                    <a href="{{ route('Add.To.Cart', $product->id)}}" class="btn btn-primary">
                                        <i class="fa fa-cart-plus"></i>    
                                    </a>
                                @else
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-danger addToWishlist"
                                            data-product-id="{{ $product->id }}">
                                            <i class="fa fa-heart"></i>
                                        </a>
                                        <div class="quantity float-right">
                                            <a href="{{ route('cart.update.decrement', $product->id) }}"
                                                class="quantity__minus"><span>-</span></a>
                                            <input name="quantity" type="text" class="quantity__input"
                                                value="{{$product->carts->sum('qty')}}">
                                            <a href="{{ route('cart.update.increment', $product->id) }}"
                                                class="quantity__plus"><span>+</span></a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            {{-- @if ($product->carts->sum('qty') !== 0)
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('wishlist.add', $product->id) }}"
                                    class="btn btn-danger addToWishlist"
                                    data-product-id="{{ $product->id }}">
                                    <i class="fa fa-heart"></i>
                                </a>
                                <div class="quantity">
                                    <a href="{{route('cart.update.decrement' , $product->id)}}" class="quantity__minus"><span>-</span></a>
                                    <input name="quantity" type="text" class="quantity__input"
                                        value="{{ $product->carts->sum('qty') }}">
                                    <a href="{{route('cart.update.increment' , $product->id)}}" class="quantity__plus"><span>+</span></a>
                                </div>
                            </div>
                    @else
                            <a href="{{ route('wishlist.add', $product->id) }}"
                                class="btn btn-danger addToWishlist"
                                data-product-id="{{ $product->id }}">
                                <i class="fa fa-heart"></i>
                            </a>
                            <a href="{{ route('Add.To.Cart', $product->id) }}"
                                class="btn btn-primary">
                                <i class="fa fa-cart-plus"></i>
                            </a>
                    @endif --}}
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>





@endsection


@push('scripts')
<script>
    $(document).ready(function() {
        $(document).on('click', '.addToWishlist', function(e) {
            {
                {
                    --e.preventDefault();
                    --
                }
            }
            var product_id = $(this).attr('data-product-id');

            $.ajax({
                type: "post"
                , url: "{{route('wishlist.add' , 'product_id')}}"
                , data: {

                    product_id: $(this).attr('data-product-id')
                    , _token: '{{csrf_token()}}'
                , }
                , success: function(data) {}
            });
        });
    });

</script>
@endpush
