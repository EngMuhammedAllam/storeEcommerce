<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">

        <div class="modal-content">
            <form action="{{route('users.store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title f-w-600" id="exampleModalLabel">Add User</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">

                    <div class="form">
                        <div class="form-group">
                            <label for="validationCustom01" class="mb-1">Name</label>
                            <input class="form-control" id="validationCustom01" type="text" name="name">
                        </div>


                        <div class="form-group mb-0">
                            <label for="email" class="mb-1">Email</label>
                            <input class="form-control dropify" id="email" type="email"
                                   name="email">
                        </div>

                        <div class="form-group">
                            <label for="permission" class="mb-1">Type</label>
                            <select name="type" id="permission" class="form-control">
                                    <option>user</option>
                                    <option>admin</option>

                            </select>
                        </div>

                        <div class="row mb-3">
                             <label for="password" class="mb-1">
                             {{ __('Password') }}
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                             </label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">


                        </div>

                        <div class="row mb-3">
                             <label for="password-confirm" class="mb-1">
                             {{ __('Confirm Password') }}
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                             </label>
                            <input id="password-confirm" type="password" class="form-control @error('password-confirm') is-invalid @enderror" name="passwordConfirm" required autocomplete="new-password">


                        </div>


                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Save</button>
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </form>               

        </div>

    </div>
</div>
