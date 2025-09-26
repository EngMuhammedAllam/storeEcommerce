@extends('dashboard.layout.layout')

@section('title')
    {{ __('User Page') }}
@endsection

@push('name')
    <style>
        img {
            border-radius: 10% !important;
        }
        
        .btn {
            height: 15px;
            width: 30px;
            border-radius: 50%;
        }
    </style>
@endpush


@section('body')
    <div class="page-body">
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="page-header-left">
                            <h3>Delivery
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
                            <li class="breadcrumb-item active">Delivery</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid Ends-->
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        @if (session()->has('fail'))
            <div class="alert alert-danger">
                {{ session()->get('fail') }}
            </div>
        @endif
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <form class="form-inline search-form search-box">

                            </form>

                            <button type="button" class="btn btn-primary mt-2 float-left" data-bs-toggle="modal"
                                data-original-title="test" data-bs-target="#exampleModal"> Add Delivery Man
                            </button>
                        </div>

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
                                            <th style="font-size: 15px">Name</th>
                                            <th style="font-size: 15px">Phone</th>
                                            <th style="font-size: 15px">Address</th>
                                            <th style="font-size: 15px">Email</th>
                                            <th style="font-size: 15px">National Id</th>
                                            <th style="font-size: 15px">Type Car</th>
                                            <th style="font-size: 15px">Car Number</th>
                                            <th style="font-size: 15px">Action</th>


                                        </tr>

                                        @foreach($delivery as $delivery)
                                            <tr>
                                                <td>{{$delivery->name}}</td>
                                                <td>{{$delivery->phone}} </td>
                                                <td>{{$delivery->address}}</td>
                                                <td>{{$delivery->email}}</td>
                                                <td>{{$delivery->national_id}}</td>
                                                <td>{{$delivery->type_car}}</td>
                                                <td>{{$delivery->car_number}}</td>
                                                <td>
                                                    <a class="fas fa-pen ms-auto me-2 fs-7 edit_delivery" data-bs-toggle="modal"
                                                    data-original-title="test" data-bs-target="#modaledit"
                                                    data-id="{{ $delivery->id }}" data-name="{{ $delivery->name }}"
                                                    id="editId" data-email="{{ $delivery->email }}"
                                                    data-phone="{{ $delivery->phone }}" data-address="{{ $delivery->address }}" data-national_id="{{ $delivery->national_id }}" data-type_car="{{ $delivery->type_car }}" data-car_number="{{ $delivery->car_number }}"" >
                                                    <i class="fa fa-edit text-success" style="cursor: pointer"></i>

                                                     </a>
                                                    {{--  wire-click="editSector({{$site->id}})" --}}
                                                    <a class="me-3" href="{{route('delivery.delete' , $delivery->id)}}" data-id="{{$delivery->id}}">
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



        <!-- Modal -->
        @include('dashboard.delivery.create')
        @include('dashboard.delivery.moddaledit')

    </div>

    </div>





    {{-- delete --}}
    <div class="modal fade" id="deletemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="" method="POST">
                <div class="modal-content">

                    <div class="modal-body">
                        @csrf
                        @method('DELETE')
                        <div class="form-group">
                            <p>Are You Sure From Deleting/p>
                                @csrf
                                <input type="hidden" name="id" id="id">
                        </div>



                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">اغلاق</button>
                        <button type="submit" class="btn btn-danger">حذف </button>
                    </div>
                </div>
            </form>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    {{-- delete --}}
@endsection


@push('javascripts')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.edit_delivery', function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let phone = $(this).data('phone');
                let email = $(this).data('email');
                let address = $(this).data('address');
                let national_id = $(this).data('national_id');
                let type_car = $(this).data('type_car');
                let car_number = $(this).data('car_number');
                // alert(id);
                $("#up_id").val(id);
                $("#up_name").val(name);
                $("#up_phone").val(phone);
                $("#up_email").val(email);
                $("#up_address").val(address);
                $("#up_national_id").val(national_id);
                $("#up_type_car").val(type_car);
                $("#up_car_number").val(car_number);
            })

        });
    </script>
@endpush
