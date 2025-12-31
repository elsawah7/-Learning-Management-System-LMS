@extends('Backend.instructor.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Course',
            'subtitle' => 'Edit Course',
        ])
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-md-12 ">

                <div class="card">
                    <div class="card-body p-4">

                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                            <h5 class="mb-4">Edit Course</h5>

                            <a href="{{ route('instructor.course.index') }}" class="btn btn-primary">Back</a>
                        </div>


                        <form class="row g-3" method="POST" action="{{ route('instructor.course.update', $course->id) }}"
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

                            <input type="hidden" name="instructor_id" value="{{ auth()->user()->id }}">

                            <div class="col-md-6">
                                <label for="name" class="form-label">Course Name</label>
                                <input class="form-control" name="course_name" id="name"
                                    placeholder="Enter The Course Name" type="text" value="{{ $course->course_name }}"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label for="slug" class="form-label">Slug</label>
                                <input class="form-control" name="course_name_slug" id="slug"
                                    placeholder="Enter The Slug" type="text" value="{{ $course->course_name_slug }}"
                                    required>
                            </div>

                            <div class="col-md-12">
                                <label for="title" class="form-label">Course Title</label>
                                <input class="form-control" name="course_title" id="title" placeholder="Enter The Title"
                                    type="text" value="{{ $course->course_title }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label">Choose Category</label>
                                <select class="form-control" name="category_id" id="category" required>
                                    <option value="" disabled selected>Select Category</option>

                                    @foreach ($categories as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $item->id == $course->category_id ? 'selected' : '' }}>{{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="subcategory" class="form-label">Choose SubCategory</label>
                                <select class="form-control" name="subcategory_id" id="subcategory" required>
                                    <option value="{{ $course->subcategory_id }}"
                                        {{ $course->subcategory_id ? 'selected' : '' }}>{{ $course->subcategory->name }}
                                    </option>

                                    {{-- ajax data will be show here --}}
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="image" class="form-label">Image</label>
                                <input class="form-control" name="course_image" id="image" type="file"
                                    accept="image/*">
                                <div style="margin-top: 10px">

                                    <img src="{{ $course->course_image ? asset($course->course_image) : '' }}"
                                        style="margin-top: 15px;{{ $course->course_image ? '' : 'display: none' }} ;"
                                        id="photoPreview" class="img-fluid">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="resources" class="form-label">Resources</label>
                                <input class="form-control" name="resources" id="resources"
                                    placeholder="Enter The Number Of Download Resource" type="number"
                                    value="{{ $course->resources }}" required>
                            </div>

                            <div class="col-md-12">
                                <label for="description" class="form-label ">Description</label>
                                <textarea class="form-control editor" name="description" id="description" placeholder="Enter The Description" required>{{ $course->description }}</textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="video_url" class="form-label">Youtube Video URL</label>
                                <input type="url" class="form-control" name="video_url" id="video_url"
                                    placeholder="Enter The Video URL" value="{{ $course->video_url }}" required>
                                <iframe id="videoPreview"
                                    style="margin-top: 15px; display: none; width: 100%; height: 400px;" frameborder="0"
                                    allowfullscreen></iframe>
                            </div>

                            <div class="col-md-6">
                                <label for="label" class="form-label">Course Label</label>
                                <select name="label" class="form-control" id="label"
                                    data-placeholder="Choose One Thing">

                                    <option disabled selected>Select Label</option>
                                    <option value="beginner" {{ $course->label == 'beginner' ? 'selected' : '' }}>Beginner
                                    </option>
                                    <option value="medium" {{ $course->label == 'medium' ? 'selected' : '' }}>Medium
                                    </option>
                                    <option value="advance" {{ $course->label == 'advance' ? 'selected' : '' }}>Advance
                                    </option>
                                </select>

                            </div>

                            <div class="col-md-12">
                                <label for="certificate" class="form-label">Certificate</label>
                                <select name="certificate" class="form-control" id="certificate"
                                    data-placeholder="Choose One Thing">
                                    <option disabled selected>Choose One</option>
                                    <option value="yes" {{ $course->certificate == 'yes' ? 'selected' : '' }}>Yes
                                    </option>
                                    <option value="no" {{ $course->certificate == 'no' ? 'selected' : '' }}>No
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-6">
                                <label for="selling_price" class="form-label">Price</label>
                                <input class="form-control" name="selling_price" id="selling_price"
                                    placeholder="Enter The Selling Price" type="number"
                                    value="{{ $course->selling_price }}">

                            </div>

                            <div class="col-md-6">
                                <label for="discount_price" class="form-label">Discount Price</label>
                                <input class="form-control" name="discount_price" id="discount_price"
                                    placeholder="Enter The Discount Price" type="number"
                                    value="{{ $course->discount_price }}">

                            </div>


                            <div class="col-md-12">
                                <label for="prerequisites" class="form-label ">Prerequisites</label>
                                <textarea class="form-control editor" name="prerequisites" id="prerequisites" placeholder="Enter The Prerequisites">{{ $course->prerequisites }}</textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="course_goal" class="form-label "
                                    style="display: flex; align-items: center; justify-content: space-between">Course
                                    Goal<button type="button" class="btn btn-primary "
                                        id="addGoalInput">+</button></label>
                                <div id = 'goalContainer'>
                                    @foreach ($course_goals as $goal)
                                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                                            <input type="text" name="course_goals[]" class="form-control"
                                                placeholder="Enter The Course Goal" value="{{ $goal->goal_name }}">
                                            <button type="button" class="btn btn-danger" id="removeGoalInput">-</button>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="d-flex align-items-center gap-3 mt-3">
                                    <div class="form-check form-check-success">
                                        <input name="best_seller" value="no" type="hidden">
                                        <input type="checkbox" class="form-check-input" id="flexCheckSuccess"
                                            style="cursor: pointer;" value="yes"
                                            {{ $course->best_seller == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="flexCheckSuccess">Best Seller</label>
                                    </div>

                                    <div class="form-check form-check-danger">
                                        <input name="featured" value="no" type="hidden">
                                        <input type="checkbox" class="form-check-input" id="flexCheckDanger"
                                            style="cursor: pointer;" value="yes"
                                            {{ $course->featured == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="flexCheckDanger">Featured</label>
                                    </div>
                                    <div class="form-check form-check-warning">
                                        <input name="highest_rated" value="no" type="hidden">
                                        <input type="checkbox" class="form-check-input" id="flexCheckWarning"
                                            style="cursor: pointer;" value="yes"
                                            {{ $course->highest_rated == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="flexCheckWarning">Highest Rated</label>
                                    </div>


                                </div>





                                <div class="col-12">
                                    <div class='d-md-flex d-grid align-items-center gap-3'>
                                        <button type="submit" class="btn btn-primary px-4 w-100">Update Course</button>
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
    <script src="{{ asset('customjs/instructor/course.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const videoUrlField = document.getElementById('video_url');
            const videoPreview = document.getElementById('videoPreview');

            // دالة لاستخراج ID الفيديو من رابط YouTube
            function extractYouTubeID(url) {
                const regex =
                    /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/;
                const match = url.match(regex);
                return match ? match[1] : null;
            }

            // عرض الفيديو الموجود مسبقًا من قاعدة البيانات
            const initialVideoUrl = videoUrlField.value;
            if (initialVideoUrl) {
                const videoID = extractYouTubeID(initialVideoUrl);
                if (videoID) {
                    videoPreview.src = `https://www.youtube.com/embed/${videoID}`;
                    videoPreview.style.display = 'block';
                }
            }

            // تحديث المعاينة عند تغيير الرابط
            videoUrlField.addEventListener('input', function() {
                const videoUrl = this.value;
                const videoID = extractYouTubeID(videoUrl);
                if (videoID) {
                    videoPreview.src = `https://www.youtube.com/embed/${videoID}`;
                    videoPreview.style.display = 'block';
                } else {
                    videoPreview.style.display = 'none';
                }
            });

            function extractYoutubeID(url) {
                const regex =
                    /(?:https?:\/\/)?(?:www\.)?(?:m\.)?youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=)([\w-]{11})(?:\S+)?/;
                const match = url.match(regex);
                return match ? match[1] : null;
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-check-input').forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    let hiddenInput = this.previousElementSibling;
                    hiddenInput.value = this.checked ? 'yes' : 'no';
                })

            })
        })
    </script>
@endpush
