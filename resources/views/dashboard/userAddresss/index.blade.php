@extends('dashboard.layout.layout')

@section('body')
    <div class="page-body">
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="page-header-left">
                            <h3> User Address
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
                            <li class="breadcrumb-item active">User Address</li>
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
                            <div class="table-responsive table-desi" style="font-size: 12px">
                                <table class="table" id="editableTable">
                                    <thead>
                                        <tr style="font-size: 10px">
                                            <th>user id</th>
                                            <th>name</th>
                                            <th>email</th>
                                            <th>phone</th>
                                            <th>country</th>
                                            <th>governorate</th>
                                            <th>city</th>
                                            <th>street </th>
                                            <th>floor number </th>
                                            <th>appartment number </th>
                                            <th>building number </th>
                                            <th>notes </th>
                                        </tr>

                                        @foreach($userAddress as $address)
                                            <tr>
                                                <td>{{$address->user_id}}</td>
                                                <td>{{$address->name}}</td>
                                                <td>{{$address->email}}</td>
                                                <td>{{$address->phone}}</td>
                                                <td>{{$address->country}}</td>
                                                <td>{{$address->governorate}}</td>
                                                <td>{{$address->city}}</td>
                                                <td>{{$address->street}}</td>
                                                <td>{{$address->floor_number}}</td>
                                                <td>{{$address->apartment_number}}</td>
                                                <td>{{$address->Building_number}}</td>
                                                <td>{{$address->notes}}</td>
                                                <td>
                                                    <a class="me-3" href="{{route('addresses.edit' , $address->id)}}" data-id="{{$address->id}}">
                                                        <i class="fa fa-edit text-success"></i>
                                                    </a>
                                                    <a class="me-3" href="{{route('addresses.delete' , $address->id)}}" data-id="">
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

