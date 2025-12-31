@extends('Backend.admin.dashboard.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Slider',
            'subtitle' => 'Edit Slider',
        ])
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-md-12 mx-auto">

                <div class="card">
                    <div class="card-body p-4">

                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                            <h5 class="mb-4"> Edit Slider</h5>

                            <a href="{{ route('admin.slider.index') }}" class="btn btn-primary">Back</a>
                        </div>


                        <form class="row g-3" method="POST" action="{{ route('admin.slider.update', $slider->id) }}"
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
                            <div class="col-md-12">
                                <label for="title" class="form-label">Slider Title</label>
                                <input type="text" class="form-control" name="title" id="title"
                                    placeholder="Enter Slider Title" value="{{ $slider->title }}">
                            </div>

                            <div class="col-md-12">
                                <label for="short_description" class="form-label">Short Description</label>
                                <textarea name="short_description" id="short_description" cols="30" rows="10"
                                    placeholder="Enter Short Description" class="form-control">
                                     {{ $slider->short_description }}
                                    </textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="video-url" class="form-label">Video Url</label>
                                <input type="text" class="form-control" name="video_url" id="video-url"
                                    placeholder="Enter Video Url" value="{{ $slider->video_url }}">
                            </div>

                            <div class="col-md-12">
                                <iframe src="" id='videoPreview'
                                    style="margin-top: 15px; display: none; width: 50%; height: 300px;" frameborder="0"
                                    allowfullscreen></iframe>
                            </div>

                            <div class="col-md-12">
                                <label for="image" class="form-label">Background Image</label>
                                <input type="file" class="form-control" name="image" id="Photo">
                            </div>
                            <div class="col-md-12">
                                <img src="{{ $slider->image ? asset($slider->image) : '' }}" id="photoPreview"
                                    width="100" height="100" alt="Category Image Preview"
                                    style="margin-top: 15px;  {{ $slider->image ? '' : 'display:none;' }}">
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
    <script>
        document.getElementById('video-url').addEventListener('input', function() {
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
@endpush
