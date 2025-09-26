@extends('dashboard.layout.layout')

@section('body')
    <div class="page-body">
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="page-header-left">
                            <h3>Settings Of Website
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
                            <li class="breadcrumb-item">Settings</li>
                            <li class="breadcrumb-item active">Settings</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid Ends-->

        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="row product-adding">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>الاعدادات</h5>
                        </div>
                        <div class="card-body">
                            <div class="digital-add needs-validation">
                                <form action="{{ route('dashboard.settings.update', $setting->id) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('post')
{{--                                    @if($errors->any())--}}
{{--                                        {!! implode('', $errors->all('<div>:message</div>')) !!}--}}
{{--                                    @endif--}}
                                    <div class="form-group">
                                        <label for="logo" class="col-form-label pt-0 "> The Logo</label>
                                        <input class="form-control" id="logo" type="file" name="logo">
                                        <img style="width: 100px; height: 100px" src="{{ asset("/images/settings/$setting->logo")}}"/>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label"> The Favicon </label>
                                        <input class="form-control" id="validationCustom05" type="file" name="favicon">
                                        <img style="width: 100px; height: 100px" src="{{ asset("/images/settings/$setting->favicon")}}"/>
                                    </div> 



                                    <div class="form-group">
                                        <label for="name" class="col-form-label pt-0"><span>*</span>
                                            Website Name
                                            @error('name')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="name" type="text" name="name" value="{{$setting->name}}">
                                    </div>


                                    <div class="form-group">
                                        <label class="col-form-label">
                                            Website Description
                                            @error('description')
                                                 <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <textarea rows="5" cols="12" name="description" >{{$setting->description}}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="email" class="col-form-label w-100">
                                             The Email

                                            @error('email')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="email" type="email" name="email" value="{{$setting->email}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="phone" class="col-form-label pt-0">
                                            Phone Number
                                            @error('phone')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="phone" type="text" name="phone" value="{{$setting->phone}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="address" class="col-form-label pt-0">
                                            Address
                                            @error('address')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="address" type="text" name="address" value="{{$setting->address}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="facebook" class="col-form-label pt-0">
                                            Facebook Link
                                            @error('facebook')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="facebook" type="text" name="facebook" value="{{$setting->facebook}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="twitter" class="col-form-label pt-0">
                                            Twitter Link
                                            @error('twitter')
                                                 <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="twitter" type="text" name="twitter" value="{{$setting->twitter}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="instagram" class="col-form-label pt-0">
                                            Instagram Link
                                            @error('instagram')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="instagram" type="text" name="instagram" value="{{$setting->instagram}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="youtube" class="col-form-label pt-0">
                                            Youtube Link
                                            @error('youtube')
                                                     <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="youtube" type="text" name="youtube" value="{{$setting->youtube}}">
                                    </div>


                                    <div class="form-group">
                                        <label for="tiktok" class="col-form-label pt-0">
                                            Tiktok Link
                                            @error('tiktok')
                                                 <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" id="tiktok" type="text" name="tiktok" value="{{$setting->tiktok}}">
                                    </div>

                                    <div class="form-group">
                                        <button class="btn btn-primary" type="submit">Save</button>
                                    </div>


                                </form>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Container-fluid Ends-->
    </div>
@endsection
