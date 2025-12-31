@extends('Backend.instructor.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Coupon',
            'subtitle' => 'Add Coupon',
        ])
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-md-12 ">

                <div class="card">
                    <div class="card-body p-4">

                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                            <h5 class="mb-4"> Add Coupon</h5>

                            <a href="{{ route('instructor.coupon.index') }}" class="btn btn-primary">Back</a>
                        </div>


                        <form class="row g-3" method="POST" action="{{ route('instructor.coupon.store') }}">
                            @csrf
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>

                                </div>
                            @endif

                            <input type="hidden" name="instructor_id" value="{{ auth()->user()->id }}">

                            <div class="col-md-6">
                                <label for="coupon_name" class="form-label">Coupon Name</label>
                                <input class="form-control" name="coupon_name" id="coupon_name"
                                    placeholder="Enter The Coupon Name" type="text" value="{{ old('coupon_name') }}"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label for="coupon_discount" class="form-label">Coupon Discount</label>
                                <input class="form-control" name="coupon_discount" id="coupon_discount"
                                    placeholder="Enter The Coupon Discount" type="price"
                                    value="{{ old('coupon_discount') }}" required>
                            </div>

                            <div class="col-md-12">
                                <label for="coupon_validity" class="form-label">Coupon Validity</label>
                                <input class="form-control" name="coupon_validity" id="coupon_validity"
                                    placeholder="Enter The Coupon Validity" type="date"
                                    value="{{ old('coupon_validity') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="coupon_status" class="form-label">Status</label>
                                <select class="form-control" name="coupon_status" id="coupon_status" required>
                                    <option value="" disabled selected>Select Status</option>
                                    <option value='1'>Active</option>
                                    <option value='0'>Inactive</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">Save</button>
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>
        <!--end row-->


    </div>
@endsection
