<!-- داخل المودال -->
<div class="modal" id="course_{{ $data->id }}">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            {{-- Modal Header --}}
            <div class="modal-header">
                <h4 class="modal-title">Add Lecture</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            {{-- Modal Body --}}
            <div class="modal-body">
                <form action="{{ route('instructor.lecture.store') }}" method="POST" enctype="multipart/form-data"
                    id="lectureForm_{{ $data->id }}">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    <input type="hidden" name="section_id" value="{{ $data->id }}">

                    <div class="col-md-12">
                        <label for="lecture_title_{{ $data->id }}" class="form-label">Lecture Title</label>
                        <input type="text" class="form-control" id="lecture_title_{{ $data->id }}"
                            name="lecture_title" placeholder="Enter Lecture Title" required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label for="video_url_{{ $data->id }}" class="form-label">Youtube Video URL</label>
                        <input type="text" class="form-control" id="video_url_{{ $data->id }}" name="url"
                            placeholder="Enter Youtube Video URL" value="{{ old('video_url') }}" required>
                        <iframe id="videoPreview_{{ $data->id }}"
                            style="margin-top: 15px; display: none; width: 100%; height: 400px;" frameborder="0"
                            allowfullscreen></iframe>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label for="video_duration" class="form-label">Video Duration</label>
                        <input type="number" step="0.01" class="form-control" id="video_duration" name="duration"
                            required>
                    </div>


                    <div class="col-md-12 mt-3">
                        <label for="content_{{ $data->id }}" class="form-label">Content</label>
                        <textarea class="form-control editor" id="content_{{ $data->id }}" name="content" required></textarea>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary w-100">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    // 1. أضف event listener للـ modal عند فتحه
    document.addEventListener('DOMContentLoaded', function() {
        // 2. استخدم event delegation للـ modals
        document.addEventListener('shown.bs.modal', function(event) {
            const modal = event.target;
            const modalId = modal.id;

            // تحقق إذا كان هذا المودال الخاص بنا
            if (modalId.startsWith('course_')) {
                const sectionId = modalId.replace('course_', '');
                const videoInput = document.getElementById('video_url_' + sectionId);
                const videoPreview = document.getElementById('videoPreview_' + sectionId);

                if (videoInput && videoPreview) {
                    // 3. أضف event listener للـ input
                    videoInput.addEventListener('input', function() {
                        let url = videoInput.value;
                        let videoId = extractYoutubeID(url);
                        if (videoId) {
                            videoPreview.src = `https://www.youtube.com/embed/${videoId}`;
                            videoPreview.style.display = 'block';
                        } else {
                            videoPreview.style.display = 'none';
                            videoPreview.src = '';
                        }
                    });

                    // 4. تنظيف عند إغلاق المودال
                    modal.addEventListener('hide.bs.modal', function() {
                        videoPreview.src = '';
                        videoPreview.style.display = 'none';
                    });
                }
            }
        });

        function extractYoutubeID(url) {
            let regex =
                /(?:https?:\/\/)?(?:www\.)?(?:m\.)?youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=)([\w-]{11})(?:\S+)?/;
            let match = url.match(regex);
            return match ? match[1] : null;
        }
    });
</script>
