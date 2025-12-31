@extends('Backend.admin.dashboard.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'SubCategory',
            'subtitle' => 'Edit SubCategory',
        ])
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-md-8 mx-auto">

                <div class="card">
                    <div class="card-body p-4">

                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                            <h5 class="mb-4"> Edit SubCategory</h5>

                            <a href="{{ route('admin.subcategory.index') }}" class="btn btn-primary">Back</a>
                        </div>


                        <form class="row g-3" method="POST"
                            action="{{ route('admin.subcategory.update', $subcategory->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>

                                </div>
                            @endif
                            <div class="col-md-6">
                                <label for="name" class="form-label">SubCategory Name</label>
                                <input type="text" class="form-control" name="name" id="name"
                                    placeholder="SubCategory Name" value="{{ $subcategory->name }}">
                            </div>

                            <div class="col-md-6">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" class="form-control" name="slug" id="slug"
                                    placeholder="Create Unique Slug" value="{{ $subcategory->slug }}">
                            </div>
                            <div class="col-md-6">
                                <label for="category" class="form-label">Category</label>
                                <select name="category_id" class="form-control" id="category">

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $category->id == $subcategory->category_id ? 'selected' : '' }}>
                                            {{ $category->name }} </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12">
                                <div class="d-md-flex d-grid align-items-center gap-3">
                                    <button type="submit" class="btn btn-primary px-4">Submit</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>
        <!--end row-->





    </div>
@endsection

@push('scripts')
    <script src="{{ asset('customjs/admin/category.js') }}"></script>
@endpush
