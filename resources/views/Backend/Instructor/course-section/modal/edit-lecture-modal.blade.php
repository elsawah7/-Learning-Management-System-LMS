<div class="modal" id="course-edit-{{ $data->id }}">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">


            <div class="modal-header">
                <h4 class="modal-title">Edit Lecture</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('instructor.lecture.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="course_id" value="{{ $data->course_id }}">
                    <input type="hidden" name="section_id" value="{{ $data->section_id }}">

                    <div class="col-md-12">
                        <label for="lecture_title_{{ $data->id }}" class="form-label">Lecture Title</label>
                        <input type="text" class="form-control" id="lecture_title_{{ $data->id }}"
                            name="lecture_title" placeholder="Enter Lecture Title" value="{{ $data->lecture_title }}"
                            required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label for="video_url_{{ $data->id }}" class="form-label">Youtube Video URL</label>
                        <input type="text" class="form-control video_url" id="video_url_{{ $data->id }}"
                            name="url" placeholder="Enter Youtube Video URL" value="{{ $data->url }}" required>
                        <iframe id="videoPreview_{{ $data->id }}"
                            style="margin-top: 15px; display: none; width: 100%; height: 400px;" frameborder="0"
                            allowfullscreen></iframe>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label for="video_duration" class="form-label">Video Duration</label>
                        <input type="number" step="0.01" class="form-control" id="video_duration" name="duration"
                            value="{{ $data->duration }}" required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label for="content_{{ $data->id }}" class="form-label">Content</label>
                        <textarea class="form-control editor" id="content_{{ $data->id }}" name="content" required>{{ $data->content }}</textarea>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary w-100">Submit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div>
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const videoInputs = document.querySelectorAll(".video_url");

            videoInputs.forEach((videoInput) => {
                const videoPreview = videoInput.closest(".col-md-12").querySelector("iframe");

                function extractYoutubeVideoId(url) {
                    const match = url.match(
                        /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/
                    );
                    return match ? match[1] : null;
                }

                function updateVideoPreview() {
                    let url = videoInput.value;
                    let videoId = extractYoutubeVideoId(url);

                    if (videoId) {
                        videoPreview.src = `https://www.youtube.com/embed/${videoId}`;
                        videoPreview.style.display = "block";
                    } else {
                        videoPreview.style.display = "none";
                    }
                }

                videoInput.addEventListener("input", updateVideoPreview);

                if (videoInput.value.trim() !== "") {
                    updateVideoPreview();
                }
            });
        });
    </script>
@endpush
