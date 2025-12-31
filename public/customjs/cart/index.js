$(document).ready(function () {
    getCart();
    fetchCart();
});

$("body").on("click", ".add-to-cart-btn", function (e) {
    e.preventDefault();

    var courseId = $(this).data("course-id");
    var quantity = 1;

    $.ajax({
        url: "/cart/add",
        method: "POST",
        data: {
            course_id: courseId,
            quantity: quantity,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.status === "success") {
                swal.fire({
                    icon: "success",
                    title: response.message,
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true,
                    position: "top-end",
                });
                getCart();

                if (response.cart_count !== undefined) {
                    $(".product-count").text(response.cart_count);
                }
            } else if (response.status === "error") {
                swal.fire({
                    icon: "error",
                    title: response.message,
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true,
                    position: "top-end",
                });
            }
        },
        error: function (xhr) {
            console.error("Error:", xhr);
            alert("حصل خطأ في إضافة الكورس للسلة");
        },
    });
});

function getCart() {
    $.ajax({
        url: "/cart/all",
        method: "GET",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.status === "success") {
                $("#cart").html(response.html);
            }
        },
        error: function (xhr) {
            let message = "An error occurred while fetching the cart.";
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            console.error(message);
        },
    });
}

function fetchCart() {
    $.ajax({
        url: "/fetch/cart",
        type: "GET",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.status === "success") {
                $("#cart-main-content").html(response.html);
            }
        },
        error: function (xhr) {
            let message = "An error occurred while fetching the cart.";
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            console.error(message);
        },
    });
}
$(document).on("click", ".remove-course-btn", function () {
    var id = $(this).data("id");
    var url = "/remove/cart"; // Define the remove route

    $.ajax({
        url: url,
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
            id: id,
        },
        success: function (response) {
            if (response.status === "success") {
                swal.fire({
                    icon: "success",
                    title: response.message,
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true,
                    position: "top-end",
                });

                getCart(); // Refresh cart display
                fetchCart(); // Refresh cart page if exists

                // Update cart count if provided
                if (response.cart_count !== undefined) {
                    $(".product-count").text(response.cart_count);
                }
            }
        },
        error: function (xhr) {
            console.error("Error:", xhr);
            alert("حصل خطأ في حذف الكورس من السلة");
        },
    });
});
