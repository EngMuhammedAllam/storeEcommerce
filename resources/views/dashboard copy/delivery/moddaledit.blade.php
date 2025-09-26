<div class="modal fade" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">

        <div class="modal-content">
            <form action="{{ route('admin.delivery.update' , $delivery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title f-w-600" id="exampleModalLabel">Add User</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">

                    <div class="form">
                        <input class="form-control" id="up_id" type="hidden" name="up_id">

                        <div class="form-group">
                            <label for="up_name" class="mb-1">name</label>
                            <input class="form-control" id="up_name" type="text" name="up_name">
                        </div>

                        <div class="form-group mb-0">
                            <label for="up_phone" class="mb-1">phone</label>
                            <input class="form-control dropify" id="up_phone" type="text"
                                   name="up_phone">
                        </div>
                        <div class="form-group mb-0">
                            <label for="up_email" class="mb-1">Email</label>
                            <input class="form-control dropify" id="up_email" type="email"
                                   name="up_email">
                        </div>
                        <div class="form-group mb-0"></div>
                        <div class="form-group mb-0">
                            <label for="up_address" class="mb-1">address</label>
                            <input class="form-control dropify" id="up_address" type="text"
                                   name="up_address">
                        </div>
                        <div class="form-group mb-0">
                            <label for="up_national_id" class="mb-1">national_id</label>
                            <input class="form-control dropify" id="up_national_id" type="text"
                                   name="up_national_id">
                        </div>
                        <div class="form-group mb-0">
                            <label for="up_type_car" class="mb-1">type_car</label>
                            <input class="form-control dropify" id="up_type_car" type="text"
                                   name="up_type_car">
                        </div>
                        <div class="form-group mb-0">
                            <label for="up_car_number" class="mb-1">car_number</label>
                            <input class="form-control dropify" id="up_car_number" type="text"
                                   name="up_car_number">
                        </div>






                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary edit_user" id='edit_user' type="submit">Save</button>
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </form>              

        </div>

    </div>
</div>
