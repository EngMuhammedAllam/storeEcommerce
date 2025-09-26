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
            height: 20px;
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
                            <h3>Users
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
                            <li class="breadcrumb-item active">Users</li>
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

                            <button type="button" class="btn btn-primary mt-md-0 mt-2" data-bs-toggle="modal"
                                data-original-title="test" data-bs-target="#exampleModal"> Add User</button>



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
                                <table class="table all-package table-category " id="editableTable"
                                    style="overflow-y: scroll; height: 600px !important;">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="overflow-y-scroll">
                                        @foreach ($users as $user)
                                            <tr>

                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->type }}</td>

                                                <td>
                                                    <a class="fas fa-pen ms-auto me-2 fs-7 edit_user" data-bs-toggle="modal"
                                                        data-original-title="test" data-bs-target="#modalediteusers"
                                                        data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                                        id="editId" data-email="{{ $user->email }}"
                                                        data-type="{{ $user->type }}">
                                                        <i class="fa fa-edit text-success" style="cursor: pointer"></i>

                                                    </a>

                                                    {{-- <button type="button" class="btn btn-primary mt-md-0 mt-2" data-bs-toggle="modal"
                                                  data-original-title="test" data-bs-target="#exampleModal">
                                                  إضافة قسم جديد
                                                  </button> --}}
                                                    {{--  wire-click="editSector({{$site->id}})" --}}
                                                    <a class="me-3" href="{{ route('users.delete', $user->id) }}"
                                                        data-id="{{ $user->id }}">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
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
        @include('dashboard.users.create')
        @include('dashboard.users.moddaledit')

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
            $(document).on('click', '.edit_user', function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let email = $(this).data('email');
                let type = $(this).data('type');
                {{-- alert(id); --}}
                $("#id_update").val(id);
                $("#up_name").val(name);
                $("#up_email").val(email);
                $("#up_type").val(type);
            })

        });
    </script>
@endpush
