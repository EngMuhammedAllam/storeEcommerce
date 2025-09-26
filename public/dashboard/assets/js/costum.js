$(document).ready(function() {
    $(".delete-confirm").on("click", function (e) {
        e.preventDefault();
        e.stopPropagation();

        // get target url from a element rel attribute
        let url = $(this).attr('rel');

        Swal.fire({
            title: "Are you sure?",
            // text: "You won't be able to revert this!",
            type: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            confirmButtonClass: "btn btn-primary",
            cancelButtonClass: "btn btn-danger ml-1",
            buttonsStyling: !1
        }).then(function (t) {
            if (t.isConfirmed) {
                // ajax delete request to this url
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    success: function(result) {
                        Swal.fire({
                            position: "bottom-end",
                            title: "Deleted!",
                            text: "Deleted Successfully!",
                            type: "success",
                            showConfirmButton: !1,
                            timer: 1700,
                            confirmButtonClass: "btn btn-primary",
                            buttonsStyling: !1,
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    }
                });
            }
        });

    });


});