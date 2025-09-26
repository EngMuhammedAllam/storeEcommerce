@extends('front.layout')

@section('content')

<!-- Banner Ends Here -->

<div class="featured-items py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-heading">
                      <h1>Products</h1>
                    <div class="line-dec"></div>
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
                                <img style="height: 200px; width: 170px" src="{{ asset("/images/products/$product->image")}}" alt="Item 1">
                                <h4>{{$product->name}}</h4>
                                <h6>{{$product->price}}</h6>
                                <a href="{{ route('wishlist.add', $product->id)}}" class="btn btn-danger addToWishlist" data-product-id="{{ $product->id }}">
                                    <i class="fa fa-heart"></i>
                                </a>
                                <a href="{{ route('Add.To.Cart', $product->id)}}" class="btn btn-primary"> 
                                    <i class="fa fa-cart-plus"></i>
                                </a>
                            </div>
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
