@extends('front.layout')

@section('content')

<div class="single-product">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-heading pt-5">

                    <h1 class="text-left">
                        <a href="/">Main Page : </a>
                        <span> wishlist <span class="sr-only">(current)</span></span>
                    </h1>
                </div>
            </div>
        </div>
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
        <div class="owl-carousel owl-theme text-left">
            @foreach ($product as $product)
            <div class="card" style="">
                <img class="card-img-top" height="300" src="{{ asset("/images/products/$product->image")}}" alt="Card image cap">
                <div class="card-body">
                    <h5 class="card-title"> Product Name {{$product->name}}</h5>
                    <p class="card-text">Price: {{$product->price}}</p>
                    <p class="card-text">{{$product->description}}</p>
                    <p> Discount: {{$product->discount_price}} </p>
                    <a href="{{ route('wishlist.remove', $product->id)}}" class="btn btn-danger mt-3 text-center">
                        <i class="fa fa-remove"></i>
                    </a>
                    <a href="{{ route('cart.add', $product->id)}}" class="btn btn-primary mt-3">
                        <i class="fa fa-cart-plus"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
</div>


@endsection
