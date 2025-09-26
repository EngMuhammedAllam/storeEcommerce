{{--@extends('front.layout')--}}

{{--@section('content')--}}
{{--<section>--}}

{{--    <br>--}}
{{--    <br>--}}
{{--    <br>--}}
{{--    <br>--}}
{{--    <br>--}}
{{--    <br>--}}
{{--    <br>--}}
{{--    <div class="container">--}}
{{--        <div class="row">--}}
{{--            @if($cart)--}}
{{--            <div class="col-md-8 alert alert-primary">--}}
{{--                <div class='row text-center'>--}}
{{--                    @foreach( $cart->items as $product)--}}
{{--                    <div class='col-6'>--}}
{{--                        <div class="card mb-2">--}}
{{--                            <div class="card-body">--}}
{{--                                <h5 class="card-title">--}}
{{--                                    {{ $product['name'] }}--}}
{{--                                </h5>--}}
{{--                                <div class="card-text">--}}
{{--                                    <p>Price : ${{$product['price']}}</p>--}}
{{--                                    <?php $image = $product['image'] ;?>--}}
{{--                                    <p class="p-2 text-center">--}}
{{--                                       <img width="200" height="200" src="{{ asset("/images/products/$image")}}" alt="" class="img-fluid">--}}
{{--                                    </p>--}}
{{--                                    <input type="text" class="form-control" name="qty" id="qty" value={{ $product['qty']}} >--}}
{{--                                    <a href="" class="form-control btn btn-danger btn-sm mt-2">Remove</a>--}}
{{--                                    --}}{{-- <a href="#" class="btn btn-secondary btn-sm">Change</a>   --}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    @endforeach--}}
{{--                </div>--}}
{{--                <p><strong>Total : ${{$cart->totalPrice}}</strong></p>--}}
{{--            </div>--}}
{{--            <div class="col-md-4">--}}
{{--                <div class="card bg-primary text-white">--}}
{{--                    <div class="card-body">--}}
{{--                        <h3 class="card-titel">--}}
{{--                            Your Cart--}}
{{--                            <hr>--}}
{{--                        </h3>--}}
{{--                        <div class="card-text">--}}
{{--                            <p>--}}
{{--                            </p>--}}
{{--                                Total Amount is ${{$cart->totalPrice}}--}}
{{--                            <p>--}}
{{--                                Total Quantities is {{$cart->totalQty}}--}}
{{--                            </p>--}}
{{--                            <a href="{{ route('cart.Chekout' , $cart->totalPrice)}}" class="btn btn-info">Chekout</a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            @else--}}
{{--            <p class="alert alert-danger">There are no items in the cart</p>--}}

{{--            @endif--}}

{{--        </div>--}}
{{--    </div>--}}
{{--    <br>--}}
{{--    <br>--}}
{{--    <br>--}}
{{--    <br>--}}
{{--</section>--}}
{{--@endsection--}}
