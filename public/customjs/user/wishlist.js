$(document).ready(function () {
    //intial load
    loadWishlist();

    const wishlistContainer = $("#wishlist-container");
    const paginationBox = $("#pagination-box");
    const resultsInfo = $(".results-info");
    // function load to wishlist items
    function loadWishlist(page = 1) {
        $.ajax({
            url: `/user/wishlist-data?page=${page}`,
            type: "GET",
            success: function (response) {
                console.log(response.wishlist);
                if (response.status === "success") {
                    // For header wishlist
                    $("#wishlist-course").html(response.html);
                    // For dashboard wishlist page
                    let wishlistData =
                        response.wishlist.data || response.wishlist;
                    if (wishlistData.length === 0) {
                        wishlistContainer.html(
                            '<div class="col-12 text-center"><p>No courses in wishlist</p></div>'
                        );
                        paginationBox.html("");
                        resultsInfo.html("");
                    } else {
                        wishlistContainer.html(""); // Clear previous content
                        wishlistData.forEach((item) => {
                            let html = `  <div class="col-lg-4 responsive-column-half">
                                         <div class="card card-item ">
                                             <div class="card-image">
                                                 <a href="/course-details/${
                                                     item.course
                                                         .course_name_slug
                                                 }"
                                                     class="d-block">
                                                     <img class="card-img-top lazy" width="240" height="180"
                                                         src="${
                                                             item.course
                                                                 .course_image
                                                         }"
                                                         data-src="${
                                                             item.course
                                                                 .course_image
                                                         }"
                                                         alt="Card image cap">
                                                 </a>
                                                 <div class="course-badge-labels">
                                                     <div class="course-badge">
                                                      ${getBadge(item.course)}
                                                     </div>
                                                     <div class="course-badge blue">
                                                        -${calculateDiscount(
                                                            item.course
                                                                .selling_price,
                                                            item.course
                                                                .discount_price
                                                        )}%
                                                       </div>
                                                 </div>
                                             </div><!-- end card-image -->


                                             <div class="card-body">
                                                 <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">${
                                                     item.course.label
                                                 }</h6>
                                                 <h5 class="card-title"><a
                                                         href="/course-details/${
                                                             item.course
                                                                 .course_name_slug
                                                         }">${
                                item.course.course_name
                            }</a>
                                                 </h5>
                                                 <p class="card-text"><a
                                                         href="/instructor/${
                                                             item.course.user
                                                                 .name
                                                         }/${
                                item.course.user.id
                            }">${item.course.user.name}</a></p>
                                                 <div class="rating-wrap d-flex align-items-center py-2">
                                                     <div class="review-stars">
                                                         <span class="rating-number">4.4</span>
                                                         <span class="la la-star"></span>
                                                         <span class="la la-star"></span>
                                                         <span class="la la-star"></span>
                                                         <span class="la la-star"></span>
                                                         <span class="la la-star-o"></span>
                                                     </div>
                                                     <span class="rating-total pl-1">(20,230)</span>
                                                 </div><!-- end rating-wrap -->

                                                 <div class="d-flex justify-content-between align-items-center">
                                                    ${getPriceHtml(item.course)}

                                                    <div class="icon-element icon-element-sm shadow-sm cursor-pointer">
                                                            <i class="la la-heart"></i>
                                                    </div>
                                                </div>
                                                <button class="btn btn-danger btn-sm w-100 delete-wishlist-item mt-2" data-id="${
                                                    item.id
                                                }">Remove</button>


                                                 </div><!-- end card-body -->
                                             </div><!-- end card -->
                                         </div><!-- end col-lg-4 -->
                                     </div>`;
                            wishlistContainer.append(html);
                        });
                        // pagination
                        if (response.wishlist.links) {
                            paginationBox.html(""); // Clear previous pagination
                            response.wishlist.links.forEach((link) => {
                                if (link.url) {
                                    let activeClass = link.active
                                        ? "active"
                                        : "";
                                    paginationBox.append(`<li class="page-item ${activeClass}">
                                    <a class="page-link" href="#" data-page="${link.label}">${link.label}</a>
                                </li>`);
                                }
                            });
                            // results info
                            resultsInfo.html(
                                `Showing ${response.wishlist.from}-${response.wishlist.to} of ${response.wishlist.total} results`
                            );
                        } else {
                            paginationBox.html("");
                            resultsInfo.html(
                                `Total ${wishlistData.length} courses in wishlist`
                            );
                        }
                    }
                }
            },
            error: function (error) {
                console.log(error);
                wishlistContainer.html(
                    '<div class="col-12 text-center"><p>Failed to load wishlist. Please try again.</p></div>'
                );
            },
        });
    }

    // function to get badge best seller or featured or highest rated
    function getBadge(course) {
        if (course.best_seller == "yes") {
            return "Best Seller";
        } else if (course.featured == "yes") {
            return "Featured";
        } else {
            return "Highest Rated";
        }
    }
    // function to calculate discount percentage
    function calculateDiscount(sellingPrice, discountPrice) {
        return (((sellingPrice - discountPrice) / sellingPrice) * 100).toFixed(
            0
        );
    }
    // function to get price html
    function getPriceHtml(course) {
        if (course.discount_price) {
            return `
            <p class="card-price text-black font-weight-bold">
            $${course.discount_price} <span
                    class="font-weight-medium">$${course.selling_price}</span>
        </p>
            `;
        }
        return `
     <span class="font-weight-bold">
        $${course.selling_price}
    </span>
        `;
    }

    // pagination click handler
    paginationBox.on("click", ".page-link", function (e) {
        e.preventDefault();
        const page = $(this).data("page");
        if (page) {
            loadWishlist(page);
        }
    });

    //delete wishlist item
    wishlistContainer.on("click", ".delete-wishlist-item", function () {
        const wishlistId = $(this).data("id");

        let url = `/user/wishlist-delete/${wishlistId}`;

        // sweet alert confirmation
        swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: {
                        _token: $("meta[name='csrf-token']").attr("content"),
                    },
                    success: function (response) {
                        console.log(response);
                        if (response.status === "success") {
                            swal.fire({
                                icon: "success",
                                title: "Deleted",
                                position: "top-end",
                                text: response.message,
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                            });

                            loadWishlist();
                        } else {
                            swal.fire({
                                icon: "Error",
                                title: "Error",
                                text: response.message,
                            });
                        }
                    },
                    error: function (error) {
                        swal.fire({
                            icon: "Error",
                            title: "Error",
                            text: "Failed to delete wishlist item. Try again later.",
                        });
                    },
                });
            }
        });
    });
});
