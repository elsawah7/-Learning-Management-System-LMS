$(document).on("click", ".wishlist-icon", function () {
    console.log("Wishlist icon clicked");
    var courseId = $(this).data("course-id");
    console.log("Course ID:", courseId);
    var iconElement = $(this).find("i"); // Find the icon inside the clicked element
    var url = "/wishlist/add";
    var token = $('meta[name="csrf-token"]').attr("content");
    console.log("CSRF Token:", token);

    $.ajax({
        url: url,
        type: "POST",

        data: {
            course_id: courseId,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },

        success: function (response) {
            console.log(response);
            Swal.fire({
                title: response.message,
                icon: response.status === "success" ? "success" : "error",
                toast: true,
                position: "top-right",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });

            // Update the icon based on the response
            if (response.status === "success") {
                updateWishlistIcon(response.wishlistCount);

                getWishlist();

                //change icon to filled heart
                iconElement.removeClass("la-heart-o").addClass("la-heart");
            }
        },
        error: function (xhr) {
            let message = "Something went wrong!";
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }

            Swal.fire({
                icon: "error",
                title: message,
                toast: true,
                position: "top-right",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        },
    });
});

function updateWishlistIcon(count) {
    $("#wishlist-count").text(count);
}

// get wishlist

function getWishlist() {
    var url = "/wishlist/all";
    $.ajax({
        url: url,
        type: "GET",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.status === "success") {
                $("#wishlist-container").html(response.html);
            }
        },
        error: function (xhr) {
            let message = "Something went wrong!";
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            console.error(message);
        },
    });
}

// Load wishlist when wishlist icon is clicked
$(document).on('click', '.shop-cart-btn', function () {
    getWishlist();
});
