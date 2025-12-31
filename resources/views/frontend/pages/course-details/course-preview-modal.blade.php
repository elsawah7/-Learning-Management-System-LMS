   <div class="modal fade modal-container" id="previewModal" tabindex="-1" role="dialog"
       aria-labelledby="previewModalTitle" aria-hidden="true">
       <div class="modal-dialog modal-dialog-centered" role="document">
           <div class="modal-content">
               <div class="modal-header border-bottom-gray">
                   <div class="pr-2">
                       <p class="pb-2 font-weight-semi-bold">Course Preview</p>
                       <h5 class="modal-title fs-19 font-weight-semi-bold lh-24" id="previewModalTitle">
                           {{ $course->course_name }}</h5>
                   </div>
                   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                       <span aria-hidden="true" class="la la-times"></span>
                   </button>
               </div><!-- end modal-header -->
               <div class="modal-body">

                   <input type="hidden" class="form-control videourl" name="url"
                       value="{{ old('url') ?? $course->video_url }}" required />
                   <iframe class="videoPreview" style="margin-top: 15px; width: 100%; height: 300px; display: none;"
                       src="" frameborder="0" allowfullscreen></iframe>




               </div><!-- end modal-body -->
           </div><!-- end modal-content -->
       </div><!-- end modal-dialog -->
   </div><!-- end modal -->

   @push('scripts')
       <script>
           document.addEventListener("DOMContentLoaded", function() {
               // YouTube video extract function
               function extractYouTubeVideoID(url) {
                   let regex =
                       /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\s]{11})/;
                   let match = url.match(regex);
                   return match ? match[1] : null;
               }

               // Listen for modal show event
               $('#previewModal').on('show.bs.modal', function() {
                   let videoUrlInput = document.querySelector(".videourl");
                   let videoPreview = document.querySelector(".videoPreview");

                   if (videoUrlInput && videoPreview) {
                       let url = videoUrlInput.value;
                       let videoID = extractYouTubeVideoID(url);

                       if (videoID) {
                           videoPreview.src = `https://www.youtube.com/embed/${videoID}`;
                           videoPreview.style.display = "block";
                       } else {
                           videoPreview.src = "";
                           videoPreview.style.display = "none";
                       }
                   }
               });
           });
       </script>
   @endpush
