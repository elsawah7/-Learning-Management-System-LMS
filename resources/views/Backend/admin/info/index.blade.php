@extends('Backend.admin.dashboard.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Info Box',
            'subtitle' => 'All-Info-Boxes',
        ])
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-title  mt-3 " style="margin-left: 15px">
                        <h5>INFO BOX-1</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.info.update', $first_info->id ?? '1') }}" class="row g-3" method="post">
                            @csrf
                            @method('PUT')
                            <div class="col-md-12">
                                <label for="icon" class="form-label">Icon</label>
                                <textarea class="form-control" name="icon" id="icon" rows="5" placeholder="Enter The svg Icon Only">{{ $first_info->icon }}
                                </textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="title" class="form-label">Title</label>
                                <input class="form-control" name="title" id="title" placeholder="Enter The Title"
                                    type="text" value="{{ $first_info->title }}" />
                            </div>

                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="description" rows="3" placeholder="Enter The Description">{{ $first_info->description }}
                                </textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Update</button>

                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-title  mt-3 " style="margin-left: 15px">
                        <h5>INFO BOX-2</h5>
                    </div>
                    <div class="card-body">
                        <form class="row g-3" method="post"
                            action="{{ route('admin.info.update', $second_info->id ?? '2') }}">
                            @csrf
                            @method('PUT')
                            <div class="col-md-12">
                                <label for="icon" class="form-label">Icon</label>

                                <textarea class="form-control" name="icon" id="icon" rows="5" placeholder="Enter The svg Icon Only">{{ $second_info->icon ?? '' }}</textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="title" class="form-label">Title</label>
                                <input class="form-control" name="title" id="title" placeholder="Enter The Title"
                                    type="text" value="{{ $second_info->title ?? '' }}" />
                            </div>

                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="description" rows="3" placeholder="Enter The Description">{{ $second_info->description ?? '' }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Update</button>

                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-title  mt-3 " style="margin-left: 15px">
                        <h5>INFO BOX-3</h5>
                    </div>
                    <div class="card-body">
                        <form class="row g-3" method="post"
                            action="{{ route('admin.info.update', $third_info->id ?? '3') }}">
                            @csrf
                            @method('PUT')

                            <div class="col-md-12">
                                <label for="icon" class="form-label">Icon</label>
                                <textarea class="form-control" name="icon" id="icon" rows="5" placeholder="Enter The svg Icon Only">{{ $third_info->icon ?? '' }}</textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="title" class="form-label">Title</label>
                                <input class="form-control" name="title" id="title" placeholder="Enter The Title"
                                    type="text" value="{{ $third_info->title ?? '' }}" />
                            </div>

                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="description" rows="3"
                                    placeholder="Enter The Description">{{ $third_info->description ?? '' }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Update</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->





    </div>
@endsection
