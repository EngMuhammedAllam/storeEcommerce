@extends('front.layout')

@push('title')
{{ __('User Page') }}
@endpush

@push('styles')

@endpush


@section('content')

<br> 
<br> 
<br> 

<div class="container p-3 d-flex justify-content-center mt-5">
    <div class="card p-4 p-m">
        <div class=" image d-flex flex-column justify-content-center align-items-center">
            <button class="btn btn-secondary"> 
                <img src="{{ asset("/images/users/$user->image")}}" height="200" width="100%" />
            </button> 
            <span class="name mt-3">UserName : {{ Auth::user()->name }}</span> 
            <span class="idd">Email : {{ Auth::user()->email }}</span>
            <div class="d-flex flex-row justify-content-center align-items-center gap-2"> <span class="idd1"> Type : {{ Auth::user()->type }}</span> </div>
            {{-- <div class="d-flex flex-row justify-content-center align-items-center mt-3"> <span class="number">1069 <span class="follow">Followers</span></span> </div> --}}
            <div class=" d-flex mt-2"> <a class="btn btn-primary" href="{{ route('profile.edit' , Auth::user()->id) }}">Edit Profile</a> </div>
 
        </div>
    </div>
</div>






@endsection
