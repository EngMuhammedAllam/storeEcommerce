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
    {{-- @dd($cart) --}}
    {{-- @dd(@json_decode($orders->->cart)) --}}

    <div class="banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="caption">
                        <h2>Ecommerce </h2>
                        <div class="line-dec"></div>
                        <p>
                            <br><br>Please tell your friends about <a rel="nofollow"
                                href="https://www.facebook.com/tooplate/">Tooplate</a> free template site. Thank you. Photo
                            credit goes to <a rel="nofollow" href="https://www.pexels.com">Pexels website</a>.
                        </p>
                        <div class="main-button">
                            <a href="#">Order Now!</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner Ends Here -->


    <div class="featured-items">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-heading">
                        <div class="line-dec"></div>
                        <h1>Main Categories</h1>
                    </div>
                </div>
                <div class="row container">
                    @if (session('success'))
                        <div class="alert alert-success btn-block" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="row owl-theme">
                        @foreach ($categories as $category)
                            <div class="col-3 mb-4">
                                <div class="featured-item">
                                    <img style="height: 200px; width: 170px"
                                        src="{{ asset("/images/categories/$category->image") }}" alt="Item 1">
                                    <h4>{{ $category->name }}</h4>
                                    <h6>{{ $category->price }}</h6>
                                    <p>
                                        <a class="btn btn-primary"
                                            href="{{ route('categories.list', $category->id) }}">{{ __('Show Category') }}
                                        </a>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Starts Here -->
        <div class="featured-items">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-heading">
                            <div class="line-dec"></div>
                            <h1>{{ __('Featured Products') }}</h1>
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
                                <div class="col-3 text-left">
                                    <div class="featured-item float-right">
                                        <a href="{{ route('product.show', $product->id) }}">
                                           <img style="height: 250px; width: 170px"
                                            src="{{ asset("/images/products/$product->image") }}" alt="Item 1">
                                        </a>
                                        <h4>{{ $product->name }}</h4>
                                        <h6>{{ $product->price }}</h6>
                                        <p class="card-text">{{ $product->description }}</p>
                                        <p> Discount: % {{ $product->discount_price }} </p>
                                        <p class="mt-3"> 
                                            {{-- <form action="" method="post" id="addproductform">
                                                @csrf
                                                <div class="ErrorMessage text-danger">
                                
                                                </div>
                    
                                                <div class="form-group my-3">
                                                    <input type="text" class="form-control" id="id" name="id" placeholder="Description" value="{{$product->id}}">
                                                </div>
                                                <div class="form-group my-3">
                                                    <input type="text" class="form-control" id="price" name="price" placeholder="Price" value="{{$product->price}}">
                                                </div>
                                                <div class="form-group my-3">
                                                    <input type="text" class="form-control" id="qty" name="price" placeholder="Price" value="{{$product->carts->sum('qty')}}">
                                                </div>
                                                <button type="submit" class="btn btn-primary my-3 add_product">
                                                    Add To Cart
                                                </button>
                                            </form> --}}
                                            @if ($product->carts->sum('qty') !== 0)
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
                                            @endif
              


                                        </p>
                                        {{-- </a> --}}
                                    </div>
                                    {{-- </a> --}}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Featred Ends Here -->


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
                        <p>Integer vel turpis ultricies, lacinia ligula id, lobortis augue. Vivamus porttitor dui id dictum
                            efficitur. Phasellus vel interdum elit.</p>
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
                                            <button id="form-submit" class="button">Subscribe Now!</button>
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
                    });


                    // function setTotal(){

                    //     total = 0;

                    //     $('.featured-item').each(function(ele){
                    //         total += parseInt($(this).find('.quantity__input').val() * $(this).find('.itemPrice').text());
                    //     })
                    //     $('#totlalPrice').text(total)
                    //     href = '/cart-Chekout/';
                    //     $('a.btnCheckOut').attr('href', href+total)
                    // 
                        
                        $(document).on('click', '.add_product', function(e) {
                            e.preventDefault();
                            let id = $('#id').val();
                            let price = $('#price').val();
                            let qty = $('#qty').val();
                            
                            alert('' + id + " " + price + " " + qty);

                            $.ajax({
                                url: '{{ route('cart.add.again') }}',
                                method: 'POST',
                                data: {
                                    id: id,
                                    price: price,
                                    qty: qty
                                },
                                success: function(res) {
                                    if (res.status == 'success') {
                                        $('#responseMessage').text(response.message);
                                    }
                                },
                                error: function(err) {
                                    let error = err.responseJSON;
                                    $.each(error.errors, function(index, value) {
                                        $('.ErrorMessage').append('<li> ' + value +
                                            ' </li>');
                                    })
                                }
                            })

                        })

                    });
    </script>
@endpush
