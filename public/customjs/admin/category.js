$(document).ready(function () {
        // listen for file input change in name field
        $('#name').on('input', function () {
            var name = $(this).val();
            var slug = name.toLowerCase() // convert to lowercase
            .replace(/ /g, '-') // replace spaces with hyphens
            .replace(/[^\w-]+/g, ''); // remove non-word characters
            $('#slug').val(slug); //set the slug input value
        });
        }
    );