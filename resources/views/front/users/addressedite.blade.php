@extends('front.layout')

@push('title')
    Add New Address
@endpush

@push('styles')
    <style>
        /*
                                                 *{
                                                     background-color: rgb(248 251 255) !important;
                                                 } */
    </style>
@endpush


@section('content')
    <br>
    <br>
    <br>
    <br>

    <div class="featured-items mt-5" style>
        <div class="container">
            <div class="card p-5" style='background-color:rgb(248 251 255) !important;'>
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="alert alert-danger">
                        {{ session()->get('error') }}
                    </div>
                @endif
                <h4>Add New Address</h4>
                <form action="{{ route('address.update') }}" method="POST" enctype="multipart/form-data"
                    style="background-color:rgb(248 251 255) !important;}}">
                    @csrf
                    <div class="row mb-5">
                        <div class="mb-3 mt-3 col-6">
                            <label for="name" class="form-label">
                                Payment Method:
                            </label>
                            <select class="form-control"  name="payment_method" id="payment_method">
                                <option value="1">Online Payment</option>
                                <option value="2">Cash</option>
                            </select>
                        </div>

                        <input type="hidden" class="form-control" id="user_id" value="{{ Auth::user()->id }}"
                            name="user_id">
                        <div class="mb-3 mt-3 col-6">
                            <label for="name" class="form-label">
                                Full name:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="name" placeholder="Enter name"
                                name="name" value='{{$useraddress->name}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="email" class="form-label">
                                Email:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="email" class="form-control" id="email" placeholder="Enter email"
                                name="email" value='{{$useraddress->email}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="phone" class="form-label">
                                Phone:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="phone" placeholder="Enter phone"
                                name="phone" value='{{$useraddress->phone}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="country" class="form-label">
                                Country:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="country" placeholder="Enter country"
                                name="country" value='{{$useraddress->country}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="governorate" class="form-label">
                                Governorate:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="governorate" placeholder="Enter governorate"
                                name="governorate" value='{{$useraddress->governorate}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="city" class="form-label">
                                city:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="city" placeholder="Enter city"
                                name="city" value='{{$useraddress->city}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="street" class="form-label">
                                Street:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="street" placeholder="Enter street"
                                name="street" value='{{$useraddress->street}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="floor_number" class="form-label">
                                Floor Number:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="floor_number" placeholder="Enter floor number"
                                name="floor_number" value='{{$useraddress->floor_number}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="apartment_number" class="form-label">
                                Apartment Number:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="apartment_number"
                                placeholder="Enter apartment number" name="apartment_number" value='{{$useraddress->apartment_number}}'>
                        </div>
                        <div class="mb-3 mt-3 col-6">
                            <label for="Building_number" class="form-label">
                                Building Number:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="Building_number"
                                placeholder="Enter Building number" name="Building_number" value='{{$useraddress->Building_number}}'>
                        </div>
                        <div class="mb-5 col-6">
                            <label for="notes" class="form-label">
                                notes:
                                @error('name')
                                    <span class="text-danger ml-5"
                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                @enderror
                            </label>
                            <input type="text" class="form-control" id="notes" placeholder="Enter notes"
                                name="notes" value='{{$useraddress->notes}}'>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>


        </div>
    </div>
@endsection


@push('scripts')
@endpush
