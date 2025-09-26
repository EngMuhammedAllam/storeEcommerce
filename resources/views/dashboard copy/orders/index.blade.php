@extends('dashboard.layout.layout')

@section('body')
    <div class="page-body">
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="page-header-left">
                            <h3> Delivery
                            </h3>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <ol class="breadcrumb pull-right">
                            <li class="breadcrumb-item">
                                <a href="index.html">
                                    <i data-feather="home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">Digital</li>
                            <li class="breadcrumb-item active">Delivery</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid Ends-->

        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">                                
                            @if(session()->has('success'))
                                <div class="alert alert-success">
                                    {{ session()->get('success') }}
                                </div>
                            @endif
                            @if(session()->has('fail'))
                                <div class="alert alert-danger">
                                    {{ session()->get('fail') }}
                                </div>
                            @endif
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="table-responsive table-desi">
                                <table class="table" id="editableTable">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Image</th>
                                            <th>Price</th>
                                            <th>Qty</th>
                                            <th>Status</th>    
                                            <th>Payment Method</th>    
                                            <th>Action</th>
                                        </tr>
                                        @foreach($orders as $order)
                                            <tr>
                                                <td>{{$order->product_name}}</td>
                                                <td>
                                                    <img src="{{ asset("./images/products/") }}/{{ $order->product->image}}" width="100" />
                                                </td>
                                                <td>{{$order->price}}</td>
                                                <td>{{$order->qty}}</td>
                                                <td>{{$order->status}}</td>
                                                <td>{{$order->payment_method}}</td>
                                                <td>
                                                    <a class="fas fa-pen ms-auto me-2 fs-7" href="{{route('orders.single-order' , $order->id)}}">
                                                        <i class="fa fa-edit text-success"></i>
                                                    </a>
                                                    {{--  wire-click="editSector({{$site->id}})" --}}
                                                    <a class="me-3" href="{{route('orders.delete' , $order->id)}}" data-id="{{$order->id}}">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid Ends-->



    </div>
    </div>
@endsection
