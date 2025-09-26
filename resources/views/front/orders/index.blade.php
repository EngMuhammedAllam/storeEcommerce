@extends('front.layout')

@section('content')
<br>
<br>
<br>
<br>
<br>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                                type="button" role="tab" aria-controls="home" aria-selected="true">Confirm</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                                type="button" role="tab" aria-controls="profile" aria-selected="false">Reject</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact"
                                type="button" role="tab" aria-controls="contact" aria-selected="false">Pending</button>
                        </li>
                    </ul>
                    
                </div>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <table class="table table-striped mt-2 mb-2">
                                <thead>
                                    <tr>
                                        <th scope="col">Title</th>
                                        <th scope="col">img</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Notes</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Del Name</th>
                                        <th scope="col">Delevery Phone</th>
                                        <th scope="col">status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($confirm as $order)  
                                    <tr class="confirm">
                                        <td>{{ $order->product_name}}</td>
                                        <td><img src="{{ asset("./images/products/") }}/{{ $order->product->image}}" width="100" /></td>
                                        <td>{{ $order->product->price}}</td>
                                        <td>{{ $order->qty}}</td>
                                        <td>{{ $order->notes}}</td>
                                        <td>{{ $order->date}}</td>
                            
                                        <td>{{ $order->delivery->name }}</td>
                                        <td>{{ $order->delivery->phone }}</td>
                                        <td>{{ $order->status}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{-- <p class="badge badge-pill badge-info mb-3 p-3 text-white">Total Price : {{ $order->price}} </p> --}}
                    </div>
                    
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <table class="table table-striped mt-2 mb-2">
                            <thead>
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">img</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reject as $order)
                                <tr class="reject">
                                    <td>{{ $order->product_name}}</td>
                                    <td><img src="{{ asset("./images/products/") }}/{{ $order->product->image}}" width="100" /></td>
                                    <td>{{ $order->product->price}}</td>
                                    <td>{{ $order->qty}}</td>
                                    <td>Paid</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- <p class="badge badge-pill badge-info mb-3 p-3 text-white">Total Price : {{ $order->price}} </p> --}}
                        
                    </div>
                    <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                        <table class="table table-striped mt-2 mb-2">
                            <thead>
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">img</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pending as $order)                           
                                    <tr class="pending">
                                        <td>{{ $order->product_name}}</td>
                                        <td><img src="{{ asset("./images/products/") }}/{{ $order->product->image}}" width="100" /></td>
                                        <td>{{ $order->product->price}}</td>
                                        <td>{{ $order->qty}}</td>
                                        <td>Paid</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            {{-- <p class="badge badge-pill badge-info mb-3 p-3 text-white">Total Price : {{ $order->price}} </p> --}}
                    </div>
                </div>
              
        </div>
    </div>
</div>


@endsection