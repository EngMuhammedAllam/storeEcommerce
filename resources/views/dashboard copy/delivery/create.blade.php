<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">

        <div class="modal-content">
            <form action="{{ route('admin.delivery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title f-w-600" id="exampleModalLabel">Add User</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">

                    <div class="form">
                        <div class="form-group">
                            <label for="name" class="mb-1">name</label>
                            <input class="form-control" id="name" type="text" name="name">
                        </div>

                        <div class="form-group mb-0">
                            <label for="phone" class="mb-1">phone</label>
                            <input class="form-control dropify" id="phone" type="text"
                                   name="phone">
                        </div>
                        <div class="form-group mb-0">
                            <label for="email" class="mb-1">Email</label>
                            <input class="form-control dropify" id="email" type="email"
                                   name="email">
                        </div>
                        <div class="form-group mb-0"></div>
                        <div class="form-group mb-0">
                            <label for="address" class="mb-1">address</label>
                            <input class="form-control dropify" id="address" type="text"
                                   name="address">
                        </div>
                        <div class="form-group mb-0">
                            <label for="national_id" class="mb-1">national_id</label>
                            <input class="form-control dropify" id="national_id" type="text"
                                   name="national_id">
                        </div>
                        <div class="form-group mb-0">
                            <label for="type_car" class="mb-1">type_car</label>
                            <input class="form-control dropify" id="type_car" type="text"
                                   name="type_car">
                        </div>
                        <div class="form-group mb-0">
                            <label for="car_number" class="mb-1">car_number</label>
                            <input class="form-control dropify" id="car_number" type="text"
                                   name="car_number">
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
