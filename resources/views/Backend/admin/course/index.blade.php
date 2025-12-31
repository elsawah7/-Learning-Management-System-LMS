@extends('Backend.admin.dashboard.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Course',
            'subtitle' => 'All Courses',
        ])
        <!--end breadcrumb-->

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">

            <h6 class="mb-0 text-uppercase">All Courses</h6>
        </div>

        <hr />
        <div class="card">
            <div class="card-body">


                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Image</th>
                                <th>CourseName</th>
                                <th>Instructor</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Show</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>


                            @foreach ($courses as $index => $course)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ asset($course->course_image) }}" alt="course image"
                                            style="width: 140px; height:80px;">
                                    </td>

                                    <td>{{ $course->course_name }}</td>
                                    <td>{{ $course->user->name }}</td>
                                    <td>{{ $course->category->name }}</td>
                                    <td>
                                        @if ($course->discount_price)
                                            <span>${{ $course->discount_price }}</span>
                                        @else
                                            <span>${{ $course->selling_price }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.course.show', $course->id) }}" class="btn btn-info">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                        </a>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" style="cursor: pointer" type="checkbox"
                                                role="switch" id="flexSwitchCheckDefault{{ $course->id }}"
                                                data-course-id="{{ $course->id }}"
                                                {{ $course->status == 1 ? 'checked' : '' }}>
                                        </div>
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
        document.addEventListener('DOMContentLoaded', function() {
            const courseStatusSwitches = document.querySelectorAll('.form-check-input[data-course-id]');

            courseStatusSwitches.forEach(function(switchEl) {
                switchEl.addEventListener('change', function() {
                    const courseId = this.getAttribute('data-course-id');
                    const newStatus = this.checked ? 1 : 0;

                    fetch("{{ route('admin.course.status') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                course_id: courseId,
                                status: newStatus,
                            }),
                        })
                        .then(function(response) {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            // Status updated successfully
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'Course status updated successfully',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                background: '#fff',
                            });
                        })
                        .catch((error) => {
                            // Revert switch state on error
                            switchEl.checked = !switchEl.checked;
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'error',
                                title: 'Could not update course status. Please try again.',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                background: '#fff',
                            });
                        });
                });
            });
        });
    </script>
@endpush
