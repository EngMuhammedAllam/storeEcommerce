@extends('front.layout')

@push('title')
{{ __('User Page') }}
@endpush

@push('styles')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

@endpush

@section('content')

<br>
<br>
<br>

<div class="container p-3 d-flex justify-content-center mt-5">
    <div class="card p-4 p-m">
        <div class=" image d-flex flex-column justify-content-center align-items-center">
            <form action="{{ route('profile.update' , Auth::user()->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">User Name</label>
                    <input type="text" class="form-control" name="name" id="name" aria-describedby="emailHelp" value={{ Auth::user()->name }}>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp" value={{ Auth::user()->email }}>
                </div>
  
                <select name="type" id="permission" class="form-control">
                    <option disabled>{{ Auth::user()->type}}</option>
                    <option>user</option>
                    <option>admin</option>

                </select>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label mt-3">Password</label>
                    <input type="password" name="password" class="form-control" placeholder='*******' id="exampleInputPassword1">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder='*******' id="exampleInputPassword1">
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>

    </div>
</div>
</div>

</div>

{{-- <form>
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Email address</label>
        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
    </div>
    <div class="mb-3">
        <label for="exampleInputPassword1" class="form-label">Password</label>
        <input type="password" class="form-control" id="exampleInputPassword1">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="exampleCheck1">
        <label class="form-check-label" for="exampleCheck1">Check me out</label>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form> --}}




@endsection
