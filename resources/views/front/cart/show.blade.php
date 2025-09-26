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
    <br>
    <br>
    <br>
    <div class="featured-items py-5 ">
        <div class="container">
            <div class="row">
                <div class="col-11">
                    <div class="card bg-primary text-white mb-3 float-center">
                        <div class="card-body">
                            <h3 class="card-titel">
                                Your Cart
                                <hr>
                            </h3>
                            <div class="card-text TotalPrice">
                                <p>
                                </p>
                                Total Amount is $ <span id="totlalPrice">{{ $totalPrice }}</span>
                                <p>
                                    Total Quantities is {{ $number }}
                                </p>

                                <a href="{{ route('Create.Address') }}" class="btn btn-info btnCheckOut">CheckOut</a>
                                    {{-- {{ route('cart.Chekout', $totalPrice) }} --}}
                            </div>
                        </div>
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

                    @foreach ($carts as $cart)
                        <div class="col-4 mb-4">
                            <div class="featured-item float-right">
                                <img style="height: 200px; width: 170px" src="/images/products/{{ $cart->product->image }}"
                                    alt="Item 1">
                                <h4>{{ $cart->product->id }}</h4>
                                <h6>{{ $cart->product->name }}</h6>
                                <div class="d-flex justify-content-between"> Qauntity :
                                    <div class="quantity">
                                        <a href="{{ route('cart.update.decrement', $cart->product_id) }}"
                                            class="quantity__minus"><span>-</span></a>
                                        <input name="quantity" type="text" class="quantity__input"
                                            value="{{ $cart->qty }}">
                                        <a href="{{ route('cart.update.increment', $cart->product_id) }}"
                                            class="quantity__plus"><span>+</span></a>
                                    </div>
                                </div>
                                <p class="price"> Price : <span class="itemPrice">{{ $cart->price }}</span></p>
                                <p> Description {{ $cart->product->description }}</p>
                                <a href="{{ route('wishlist.add', $cart->product->id) }}"
                                    class="btn btn-primary addToWishlist" data-product-id="{{ $cart->product->id }}">
                                    <i class="fa fa-heart"></i>
                                </a>
                                <a href="{{ route('cart.delete', $cart->id) }}" class="btn btn-danger">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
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
            })

        });
    </script>
@endpush
