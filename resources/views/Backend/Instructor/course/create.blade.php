@extends('Backend.instructor.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Course',
            'subtitle' => 'Add Course',
        ])
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-md-12 ">

                <div class="card">
                    <div class="card-body p-4">

                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                            <h5 class="mb-4"> Add Course</h5>

                            <a href="{{ route('instructor.course.index') }}" class="btn btn-primary">Back</a>
                        </div>


                        <form class="row g-3" method="POST" action="{{ route('instructor.course.store') }}"
                            enctype="multipart/form-data">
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
                                <label for="name" class="form-label">Course Name</label>
                                <input class="form-control" name="course_name" id="name"
                                    placeholder="Enter The Course Name" type="text" value="{{ old('course_name') }}"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label for="slug" class="form-label">Slug</label>
                                <input class="form-control" name="course_name_slug" id="slug"
                                    placeholder="Enter The Slug" type="text" value="{{ old('course_name_slug') }}"
                                    required>
                            </div>

                            <div class="col-md-12">
                                <label for="title" class="form-label">Course Title</label>
                                <input class="form-control" name="course_title" id="title" placeholder="Enter The Title"
                                    type="text" value="{{ old('course_title') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label">Choose Category</label>
                                <select class="form-control" name="category_id" id="category" required>
                                    <option value="" disabled selected>Select Category</option>
                                    @foreach ($categories as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="subcategory" class="form-label">Choose SubCategory</label>
                                <select class="form-control" name="subcategory_id" id="subcategory" required>
                                    <option value="" disabled selected>Select SubCategory</option>
                                    {{-- ajax data will be show here --}}
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="image" class="form-label">Image</label>
                                <input class="form-control" name="course_image" id="image" type="file" required
                                    accept="image/*">
                                <div style="margin-top: 10px">
                                    <img src="" alt="" id="photoPreview" class="img-fluid"
                                        style="margin-top: 15px; display: none;">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="resources" class="form-label">Resources</label>
                                <input class="form-control" name="resources" id="resources"
                                    placeholder="Enter The Number Of Download Resource" type="number"
                                    value="{{ old('course_resources') }}" required>
                            </div>

                            <div class="col-md-12">
                                <label for="description" class="form-label ">Description</label>
                                <textarea class="form-control editor" name="description" id="description" placeholder="Enter The Description" required>{{ old('description') }}</textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="video_url" class="form-label">Youtube Video URL</label>
                                <input type="url" class="form-control" name="video_url" id="video_url"
                                    placeholder="Enter The Video URL" value="{{ old('video_url') }}" required>
                                <iframe id="videoPreview"
                                    style="margin-top: 15px; display: none; width: 100%; height: 400px;" frameborder="0"
                                    allowfullscreen></iframe>
                            </div>

                            <div class="col-md-6">
                                <label for="label" class="form-label">Course Label</label>
                                <select name="label" class="form-control" id="label"
                                    data-placeholder="Choose One Thing">
                                    <option selected disabled>Select</option>
                                    <option value="beginner">Beginner</option>
                                    <option value="medium">Medium</option>
                                    <option value="advance">Advance</option>
                                </select>

                            </div>

                            <div class="col-md-12">
                                <label for="certificate" class="form-label">Certificate</label>
                                <select name="certificate" class="form-control" id="certificate"
                                    data-placeholder="Choose One Thing">
                                    <option selected disabled>Select</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>

                                </select>

                            </div>

                            <div class="col-md-6">
                                <label for="selling_price" class="form-label">Price</label>
                                <input class="form-control" name="selling_price" id="selling_price"
                                    placeholder="Enter The Selling Price" type="number"
                                    value="{{ old('selling_price') }}">

                            </div>

                            <div class="col-md-6">
                                <label for="discount_price" class="form-label">Discount Price</label>
                                <input class="form-control" name="discount_price" id="discount_price"
                                    placeholder="Enter The Discount Price" type="number"
                                    value="{{ old('discount_price') }}">

                            </div>


                            <div class="col-md-12">
                                <label for="prerequisites" class="form-label ">Prerequisites</label>
                                <textarea class="form-control editor" name="prerequisites" id="prerequisites" placeholder="Enter The Prerequisites">{{ old('prerequisites') }}</textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="course_goal" class="form-label ">Course Goal</label>
                                <div id = 'goalContainer'>
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                                        <input type="text" name="course_goals[]" class="form-control"
                                            placeholder="Enter The Course Goal">
                                        <button type="button" class="btn btn-primary " id="addGoalInput">+</button>
                                    </div>
                                </div>

                            </div>

                            <div class="d-flex align-items-center gap-3 mt-3">
                                <div class="form-check form-check-success">
                                    <input name="best_seller" value="no" type="hidden">
                                    <input type="checkbox" class="form-check-input" id="flexCheckSuccess"
                                        style="cursor: pointer;">
                                    <label class="form-check-label" for="flexCheckSuccess">Best Seller</label>
                                </div>

                                <div class="form-check form-check-danger">
                                    <input name="featured" value="no" type="hidden">
                                    <input type="checkbox" class="form-check-input" id="flexCheckDanger"
                                        style="cursor: pointer;">
                                    <label class="form-check-label" for="flexCheckDanger">Featured</label>
                                </div>
                                <div class="form-check form-check-warning">
                                    <input name="highest_rated" value="no" type="hidden">
                                    <input type="checkbox" class="form-check-input" id="flexCheckWarning"
                                        style="cursor: pointer;">
                                    <label class="form-check-label" for="flexCheckWarning">Highest Rated</label>
                                </div>


                            </div>





                            <div class="col-12">
                                <div class='d-md-flex d-grid align-items-center gap-3'>
                                    <button type="submit" class="btn btn-primary px-4 w-100">Create Course</button>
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
        document.getElementById('video_url').addEventListener('input', function() {
            const videoUrl = this.value; // get the Youtube video URL from the input field
            const videoPreview = document.getElementById('videoPreview') // get the iframe element
            if (videoUrl) {
                // extract Youtube video ID from the URL
                const videoId = extractYoutubeID(videoUrl);
                if (videoId) {
                    // set the iframe source to the YouTube video
                    videoPreview.src = `https://www.youtube.com/embed/${videoId}`;
                    videoPreview.style.display = 'block';
                } else {
                    alert('Invalid YouTube URL');
                    videoPreview.style.display = 'none';
                    videoPreview.src = '';

                }
            } else {
                // hide the iframe if the input field is empty
                videoPreview.style.display = 'none';
                videoPreview.src = '';
            }
        });
        // function to extract video ID from YouTube URL
        function extractYoutubeID(url) {
            const regex =
                /(?:https?:\/\/)?(?:www\.)?(?:m\.)?youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=)([\w-]{11})(?:\S+)?/;
            const match = url.match(regex);
            return match ? match[1] : null;

        }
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
