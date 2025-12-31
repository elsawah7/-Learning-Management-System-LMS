@extends('Backend.admin.dashboard.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Instructors',
            'subtitle' => 'Active instructors',
        ])
        <!--end breadcrumb-->

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">

            <h6 class="mb-0 text-uppercase">Active Instructors</h6>
            <a href="{{ route('admin.instructor.index') }}" class="btn btn-primary">All Instructors</a>

        </div>

        <hr />
        <div class="card">
            <div class="card-body">


                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>


                            @foreach ($instructors as $index => $instructor)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ $instructor->image ? asset($instructor->image) : asset('images/img-loading.png') }}"
                                            alt="Instructor image" style="width: 70px; height:40px;">
                                    </td>
                                    <td>{{ $instructor->name }}</td>
                                    <td>{{ $instructor->email }}</td>
                                    <td>{{ $instructor->phone }}</td>
                                    <td>
                                        @if ($instructor->status == 1)
                                            <span class="badge bg-gradient-quepal text-white shadow-sm w-100">Active</span>
                                        @else
                                            <span class="badge bg-danger text-white shadow-sm w-100">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" style="cursor: pointer;"
                                                role="switch" id="flexSwitchCheckCheckedDefault{{ $instructor->id }}"
                                                data-user-id="{{ $instructor->id }}"
                                                {{ $instructor->status == 1 ? 'checked' : '' }}>
                                        </div>
                                    </td>



                                </tr>
                            @endforeach
                        </tbody>


                    </table>
                </div>
            </div>
        </div>
        <form method="post" id="delete-form" style="display: none">
            @csrf
            @method('DELETE')
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $('.form-check-input').on('change', function() {
            const userId = $(this).data('user-id'); //get user id
            const status = $(this).is(':checked') ? 1 : 0; //get status (1 active, 0 inactive)
            const row = $(this).closest('tr'); //find the parent row of the checkbox
            $.ajax({
                url: "{{ route('admin.instructor.update.status') }}",
                type: "POST",

                data: {
                    _token: "{{ csrf_token() }}",
                    user_id: userId,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        //update status dynamically
                        const statusBadge = row.find('td:nth-child(6) .badge');

                        if (status == 1) {
                            statusBadge.removeClass('bg-danger');
                            statusBadge.addClass('bg-gradient-quepal');
                            statusBadge.text('Active');
                        } else {
                            statusBadge.removeClass('bg-gradient-quepal');
                            statusBadge.addClass('bg-danger');
                            statusBadge.text('Inactive');
                        }
                        //show alert toast Notification
                        swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 3000
                        });

                    } else {
                        swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Error: ' + response.message,
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }

                },

                error: function(xhr, status, error) {
                    console.error('AJAX Error: ' + error);
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'An Error Occurred While Updating Status',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            })

        });
    </script>
@endpush
