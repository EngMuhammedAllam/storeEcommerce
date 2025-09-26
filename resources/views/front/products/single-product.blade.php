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
    <!-- Page Content -->
    <!-- Single Starts Here -->
    <div class="single-product">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-heading">
                        <div class="line-dec"></div>
                        <h1>Single Product</h1>
                    </div>
                </div>
                <div class="col-md-4" height="200px">
                    <div class="product-slider">
                        <div id="slider" class="flexslider">
                            <img width="100%" height="350px" src="{{ asset("/images/products/$product->image") }}" />
                            <!--items mirrored twice, total of 12 -->
                        </div>

                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right-content">
                        <h4>{{ $product->name }}</h4>
                        <h6>{{ $product->price }}</h6>
                        <p>{{ $product->description }} </p>
                        <span>{{ $product->discount_price }} </span>
                        <br>
                        @if ($product->carts->sum('qty') !== 0)
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-danger addToWishlist"
                                    data-product-id="{{ $product->id }}">
                                    <i class="fa fa-heart"></i>
                                </a>
                                <div class="quantity float-right">
                                    <a href="{{ route('cart.update.decrement', $product->id) }}"
                                        class="quantity__minus"><span>-</span></a>
                                    <input name="quantity" type="text" class="quantity__input"
                                        value="{{ $product->carts->sum('qty') }}">
                                    <a href="{{ route('cart.update.increment', $product->id) }}"
                                        class="quantity__plus"><span>+</span></a>
                                </div>
                            </div>

                            {{-- <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-danger addToWishlist"
                            data-product-id="{{ $product->id }}">
                            <i class="fa fa-heart"></i>
                          </a>
                          <div class="d-flex justify-content-between mb-3">
                              <div class="quantity">
                                  <a href="{{ route('cart.update.decrement', $product->id) }}"
                                      class="quantity__minus"><span>-</span></a>
                                  <input name="quantity" type="text" class="quantity__input" value="{{$cart->qty}}">
                                  <a href="{{ route('cart.update.increment', $product->id) }}"
                                      class="quantity__plus"><span>+</span></a>
                              </div> --}}
                    </div>
                    @endif
                    <form action="" method="get">
                        {{-- <label for="quantity">Quantity:</label>
                <input name="quantity" type="quantity" class="quantity-text" id="quantity" 
                	onfocus="if(this.value == '1') { this.value = ''; }" 
                    onBlur="if(this.value == '') { this.value = '1';}"
                    value="1"> --}}
                    </form>


                    @if ($product->carts->sum('qty') == 0)
                        <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-danger addToWishlist"
                            data-product-id="{{ $product->id }}">
                            <i class="fa fa-heart"></i>
                        </a>
                        <a href="{{ route('Add.To.Cart', $product->id) }}" class="btn btn-primary">
                            <i class="fa fa-cart-plus"></i>
                        </a>
                    @endif
                    <div class="down-content">
                        <div class="categories">
                            <h6>section : <span>{{ $product->category->name }}</span></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Single Page Ends Here -->


    <!-- Similar Starts Here -->
    <div class="featured-items">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-heading">
                        <div class="line-dec"></div>
                        <h1>You May Also Like</h1>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="owl-carousel owl-theme">

                        @foreach ($products as $product)
                            <a href="{{ route('product.show', $product->id) }}">
                                <div class="featured-item">
                                    <img style="height: 250px; width: 200px"
                                        src="{{ asset('images/products/' . $product->image) }}" alt="Item 1">
                                    <h4>{{ $product->name }}</h4>
                                    <h6>{{ $product->price }}</h6>
                                </div>
                            </a>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Similar Ends Here -->


    <!-- Subscribe Form Starts Here -->
    <div class="subscribe-form">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-heading">
                        <div class="line-dec"></div>
                        <h1>Subscribe on PIXIE now!</h1>
                    </div>
                </div>
                <div class="col-md-8 offset-md-2">
                    <div class="main-content">
                        <p>Godard four dollar toast prism, authentic heirloom raw denim messenger bag gochujang put a bird
                            on it celiac readymade vice.</p>
                        <div class="container">
                            <form id="subscribe" action="" method="get">
                                <div class="row">
                                    <div class="col-md-7">
                                        <fieldset>
                                            <input name="email" type="text" class="form-control" id="email"
                                                onfocus="if(this.value == 'Your Email...') { this.value = ''; }"
                                                onBlur="if(this.value == '') { this.value = 'Your Email...';}"
                                                value="Your Email..." required="">
                                        </fieldset>
                                    </div>
                                    <div class="col-md-5">
                                        <fieldset>
                                            <button type="submit" id="form-submit" class="button">Subscribe Now!</button>
                                        </fieldset>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Subscribe Form Ends Here -->
@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            const minus = $('.quantity__minus');
            const plus = $('.quantity__plus');
            const input = $('.quantity__input');

            minus.click(function(e) {
                // e.preventDefault();
                var value = $(this).parent('.quantity').find('.quantity__input').val();
                if (value > 1) {
                    value--;
                }
                $(this).parent('.quantity').find('.quantity__input').val(value);
                setTotal()
            });

            plus.click(function(e) {
                // e.preventDefault();
                var value = $(this).parent('.quantity').find('.quantity__input').val();
                var price = $(this).parent('.TotalPrice').find('.totalPrice');
                value++;
                price++;
                $(this).parent('.quantity').find('.quantity__input').val(value);
                $(this).parent('.TotalPrice').find('.totalPrice');
                setTotal()
            })

        });
    </script>
@endpush
