@extends('Backend.instructor.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Courses',
            'subtitle' => 'All-Courses',
        ])
        <!--end breadcrumb-->

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">

            <h6 class="mb-0 text-uppercase">All Courses</h6>
            <a href="{{ route('instructor.course.create') }}" class="btn btn-primary">Add Course</a>
        </div>

        <hr />
        <div class="card">
            <div class="card-body">


                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Thumbnail</th>
                                <th>Course Name</th>
                                <th>Category</th>
                                <th>SubCategory</th>
                                <th>Price</th>
                                <th>Discount Price</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>


                            @foreach ($courses as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ $item->course_image ? asset($item->course_image) : 'No Image Found' }}"
                                            alt="Course Image" width="140px" height="70px">
                                    </td>
                                    <td>{{ $item->course_name }}</td>
                                    <td>{{ $item->category->name }}</td>
                                    <td>{{ $item->subcategory->name }}</td>
                                    <td>{{ $item->selling_price }}</td>
                                    <td>{{ $item->discount_price }}</td>



                                    <td>
                                        <a href="{{ route('instructor.course.edit', $item->id) }}" class="btn btn-info">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                <path
                                                    d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                <path fill-rule="evenodd"
                                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                            </svg>
                                        </a>
                                        <a href="javascript:void(0)" class="btn btn-danger delete-item"
                                            style="margin-left: 5px;" data-id="{{ $item->id }}">
                                            <svg xmlns = "http://www.w3.org/2000/svg" width = "16" height = "16"
                                                fill = "currentColor" class = "bi bi-trash" viewBox = "0 0 16 16">
                                                <path
                                                    d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.618 4.5l.853 10.66a1 1 0 0 0 .995.84h6.23a1 1 0 0 0 .995-.84l.853-10.66H4.618Z" />
                                            </svg>
                                        </a>
                                        <form method="post" id="delete-form" style="display: none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <a href="{{ route('instructor.course-section.show', $item->id) }}"
                                            class="btn btn-success" style="margin-left:10px">

                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-card-list" viewBox="0 0 16 16">
                                                <path
                                                    d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5H1.5a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5zm-13 1.5v1h1v-1zm0 2v1h1v-1zm0 2v1h1v-1z" />
                                                <path
                                                    d="M5 4.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5z" />
                                            </svg>

                                        </a>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>


                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.delete-item', function(e) {

            e.preventDefault();
            let courseId = $(this).data('id');
            let deleteUrl = "{{ route('instructor.course.destroy', ':id') }}".replace(':id', courseId);

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'

            }).then((result) => {

                if (result.isConfirmed) {

                    $('#delete-form').attr('action', deleteUrl).submit();

                }
            })
        });
    </script>
@endpush
