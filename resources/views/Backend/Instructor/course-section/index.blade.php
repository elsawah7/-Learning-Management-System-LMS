@extends('Backend.instructor.master')

@section('content')
    <div class="page-content">
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Course',
            'subtitle' => 'Sections',
        ])

        <div class="row">
            <div class="col-12 col-lg-12">

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                    <h6 class="mb-0 text-uppercase">All Content Sections</h6>
                    <a href="{{ route('instructor.course.index') }}" class="btn btn-danger">Back</a>
                </div>

                <hr>

                <div class="card radius-10">
                    <div class="card-body d-flex align-items-center">

                        <img src="{{ $course->course_image ?? '' }}" class="rounded-circle p-1 border" width="90"
                            height="90" alt="Course Image">

                        <div class="flex-grow-1 ms-3">
                            <h6 class="mt-0">{{ $course->course_name }}</h6>
                            <p class="mb-0">{{ $course->course_title }}</p>
                        </div>

                        <div>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                Add Section
                            </button>
                            {{-- course section modal --}}
                            @include('Backend.Instructor.course-section.modal.create-section-modal')
                        </div>

                    </div>
                </div>

                @foreach ($course_wise_lectures as $data)
                    <div class="card col-md-12 radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <!-- Icon - علامة + صغيرة -->
                                    <svg style="cursor: pointer; width: 16px; height: 16px;" data-bs-toggle="collapse"
                                        data-bs-target="#demo{{ $data->id }}" xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor" viewBox="0 0 16 16">
                                        <path
                                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                                    </svg>
                                    {{-- title --}}
                                    <div class="ms-3">
                                        <h6 class="mt-0 mb-0">{{ $data->section_title }}</h6>
                                    </div>
                                </div>
                                <!-- Button -->
                                <div style="display: flex; align-items: center; gap: 10px">
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#course_{{ $data->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
                                            <path
                                                d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12zm0-1H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z" />
                                            <path
                                                d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                                        </svg>
                                    </button>
                                    <div>
                                        <a href="javascript:void(0)" class="btn btn-danger delete-section"
                                            data-id="{{ $data->id }}" style="margin-left: 10px">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                <path
                                                    d="M5.5 5.5A.5.5 0 0 1 6 5h4a.5.5 0 0 1 0 1H6a.5.5 0 0 1-.5-.5zm1 2A.5.5 0 0 1 7 7h2a.5.5 0 0 1 0 1H7a.5.5 0 0 1-.5-.5zm1 2A.5.5 0 0 1 8 9h1a.5.5 0 0 1 0 1H8a.5.5 0 0 1-.5-.5z" />
                                                <path
                                                    d="M14 3h-3.5l-1-1h-3l-1 1H2v1h12V3zm-1 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5h10z" />
                                            </svg>
                                        </a>
                                        <form id="delete-form" style="display: none" method="POST">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                    </div>

                                </div>

                            </div>
                            <hr>
                            <div id="demo{{ $data->id }}" class="mt-3 collapse">
                                @foreach ($data->lectures as $lecture)
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <div style="display: flex; gap: 10px">
                                            <span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-play-fill" viewBox="0 0 16 16">
                                                    <path
                                                        d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393z">
                                                    </path>
                                                </svg>
                                            </span>
                                            <p>{{ $lecture->lecture_title }}</p>
                                        </div>

                                        <div>
                                            <a class="btn btn-dark" data-bs-toggle="modal"
                                                data-bs-target="#course-edit-{{ $lecture->id }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 16 16" fill="currentColor">
                                                    <path
                                                        d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2.146-2.147L13.354.5a.5.5 0 0 1 .707 0l1.44 1.44z" />
                                                    <path d="M12.146 3.854 3 13l-1 4 4-1 9.146-9.146-2-2z" />
                                                    <path fill-rule="evenodd"
                                                        d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11A1.5 1.5 0 0 0 15 13.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11A.5.5 0 0 1 2 13.5v-11A.5.5 0 0 1 2.5 2h6a.5.5 0 0 0 0-1h-6A1.5 1.5 0 0 0 1 2.5v11z" />
                                                </svg>
                                            </a>
                                            <a class="btn btn-danger delete-lecture" data-id="{{ $lecture->id }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                    <polyline points="3 6 5 6 21 6" />
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                    <path d="M10 11v6" />
                                                    <path d="M14 11v6" />
                                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                                </svg>
                                            </a>


                                            <form id="delete-lecture-form-{{ $lecture->id }}" method="POST"
                                                style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                        </div>
                                    </div>

                                    <div style="margin-top: 10px"></div>

                                    {{-- edit lecture modal --}}
                                    @include('Backend.Instructor.course-section.modal.edit-lecture-modal', [
                                        'data' => $lecture,
                                    ])
                                @endforeach
                            </div>

                        </div>


                    </div>

                    {{-- إضافة المودال لكل section داخل الـ foreach --}}
                    @include('backend.instructor.course-section.modal.create-lecture-modal', [
                        'data' => $data,
                    ])
                @endforeach

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.delete-section', function(e) {
            e.preventDefault();
            let Id = $(this).data('id');
            let deleteUrl = "{{ route('instructor.course-section.destroy', ':id') }}".replace(':id', Id);
            swal.fire({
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

    <script>
        // Delete Lecture
        $(document).on('click', '.delete-lecture', function(e) {
            e.preventDefault();
            let Id = $(this).data('id');
            let deleteUrl = "{{ route('instructor.lecture.destroy', ':id') }}".replace(':id', Id);

            swal.fire({
                title: 'Are you sure?',
                text: "This lecture will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-lecture-form-' + Id).attr('action', deleteUrl).submit();
                }
            })
        });
    </script>
@endpush
