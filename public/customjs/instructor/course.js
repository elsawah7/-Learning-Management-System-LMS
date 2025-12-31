$(document).ready(function () {
    // listen for file input change in name field
    $("#name").on("input", function () {
        var name = $(this).val();
        var slug = name
            .toLowerCase() // convert to lowercase
            .replace(/ /g, "-") // replace spaces with hyphens
            .replace(/[^\w-]+/g, ""); // remove non-word characters
        $("#slug").val(slug); //set the slug input value
    });

    // image preview for course image input
    $("#image").on("change", function () {
        var input = this;
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $("#photoPreview").attr("src", e.target.result);
                $("#photoPreview").show();
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            $("#photoPreview").hide();
            $("#photoPreview").attr("src", "");
        }
    });

    /*dynamic dependent jquery */

    $("#category").on("change", function () {
        var categoryID = $(this).val();
        if (categoryID) {
            $.ajax({
                url: "/instructor/get-subcategory/" + categoryID,
                method: "get",
                headers: {
                    "x-csrf-token": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                success: function (data) {
                    $("#subcategory").empty();
                    $("#subcategory").append(
                        '<option value="" disabled selected>Select SubCategory</option>'
                    );
                    $.each(data, function (key, value) {
                        $("#subcategory").append(
                            '<option value="' +
                                parseInt(value.id) +
                                '">' +
                                value.name +
                                "</option>"
                        );
                    });
                },
                error: function () {
                    alert("Failed to load subcategories");
                },
            });
        } else {
            $("#subcategory").empty();
            $("#subcategory").append(
                '<option value="" disabled selected>Select SubCategory</option>'
            );
        }
    });

    // Course Goal Script
    $("#addGoalInput").on("click", function (e) {
        e.preventDefault(); // Prevent Default behaviour

        $("#goalContainer").append(`
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                <input type="text" class="form-control" name="course_goals[]" placeholder="Enter Course Goal" />
                <button type="button" class="btn btn-danger removeGoalInput">-</button>
            </div>
        `);
    });

    // Remove an input field
    $(document).on("click", ".removeGoalInput", function () {
        $(this).closest("div").remove();
    });
});
