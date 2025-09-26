@extends('dashboard.layout.layout')

@section('body')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>{{ $order->product_name }}</h4>
                </div>
                <div class="card-body">
                    <img src="{{ asset('./images/products/') }}/{{ $order->product->image }}" alt="">
                    <h6 class="mt-3">Price : {{ $order->price }}</h6>
                    <h6 class="mt-3">Quantity : {{ $order->qty }}</h6>
                </div>
            </div>
        </div>
        <div class="col-md-6">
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
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            {{-- <a href="{{ route('order.confirm', $order->id) }}" class="btn btn-primary"> --}}
                                    <form action="{{ route('order.confirm', $order->id) }}" method="POST">
                                        @csrf
                                        @method('post')
                                        <div class="form-group">
                                            <label for="delivery" class="mb-1"></label>
                                            <select class="form-control" name="status" class="form-control">
                                                 <option value="pending" selected>Pending</option>
                                                 <option value="confirm">Confirm</option>
                                                 <option value="reject">Reject</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="date" class="mb-1">Date</label>
                                            <input class="form-control" id="date" type="date" name="date" value="{{ $order->date }}">
                                        </div>
                                        <div class="form-group">
                                            <label for="notes" class="mb-1">Notes</label>
                                            <input class="form-control" id="notes" type="text" name="notes" value="{{ $order->notes }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="delivery" class="mb-1">Delivery Man</label>
                                            <select class="form-control" name="delivery" id="delivery" >
                                                {{-- <option value="1" disabled selected> {{ $order->delivery->name }} </option> --}}
                                                @foreach ($delivery as $delivery)
                                                    <option value="">
                                                        {{ $delivery->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        {{-- <input type="text" name="text" class="form-control mt-3 mb-3"> --}}
                                        <input type="submit" class="btn btn-success" value="update">
                                    </form>
                                
                            {{-- </a> --}}

                        </div>
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <a href="{{ route('reject.order', $order->id) }}" class="btn btn-danger">
                                @if ($order->status == 0)
                                    <span>Rejected</span>
                                @else
                                    <span>Reject</span>
                                @endif
                            </a>
                        </div>
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            @if ($order->status == 2)
                                <button class="btn btn-primary">
                                    <span>Pending</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
