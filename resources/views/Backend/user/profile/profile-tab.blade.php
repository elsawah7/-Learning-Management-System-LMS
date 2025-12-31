   <div class="tab-pane fade show active" id="edit-profile" role="tabpanel" aria-labelledby="edit-profile-tab">

       <form method="post" class="row pt-40px" action="{{ route('user.profile.store') }}" enctype="multipart/form-data">
           @csrf
           <div class="setting-body">
               @if ($errors->any())
                   <div class="col-lg-12">
                       <div class="alert alert-danger">
                           <ul>
                               @foreach ($errors->all() as $error)
                                   <li>{{ $error }}</li>
                               @endforeach
                           </ul>
                       </div>
                   </div>
               @endif
               <h3 class="fs-17 font-weight-semi-bold pb-4">Edit Profile</h3>

               <div class="media media-card align-items-center">
                   <div class="media-img media-img-lg mr-4 bg-gray">
                       <img class="mr-3" id="photoPreview"
                           src="{{ auth()->user()->photo ? asset(auth()->user()->photo) : asset('frontend/images/small-avatar-1.jpg') }}"
                           alt="">
                   </div>
                   <div class="media-body">
                       <div class="file-upload-wrap file-upload-wrap-2">

                           <input type="file" name="photo" id="photo"
                               class="multi file-upload-input with-preview" multiple>
                           <span class="file-upload-text"><i class="la la-photo mr-2"></i>Upload a
                               Photo</span>
                       </div><!-- file-upload-wrap -->
                       <p class="fs-14">Max file size is 5MB, Minimum dimension: 200x200 And Suitable
                           files are .jpg & .png</p>
                   </div>
               </div><!-- end media -->
               <div class="row mt-4">
                   <div class="input-box col-lg-6">
                       <label class="label-text">First Name</label>
                       <div class="form-group">
                           <input class="form-control form--control" type="text" name="first_name"
                               value="{{ old('first_name', auth()->user()->first_name) }}">
                           <span class="la la-user input-icon"></span>
                       </div>
                   </div><!-- end input-box -->

                   <div class="input-box col-lg-6">
                       <label class="label-text">Last Name</label>
                       <div class="form-group">
                           <input class="form-control form--control" type="text" name="last_name"
                               value="{{ old('last_name', auth()->user()->last_name) }}">
                           <span class="la la-user input-icon"></span>
                       </div>
                   </div><!-- end input-box -->
                   <div class="input-box col-lg-6">
                       <label class="label-text">User Name</label>
                       <div class="form-group">
                           <input class="form-control form--control" type="text" name="name"
                               value="{{ old('name', auth()->user()->name) }}">
                           <span class="la la-user input-icon"></span>
                       </div>
                   </div><!-- end input-box -->
                   <div class="input-box col-lg-6">
                       <label class="label-text">Email Address</label>
                       <div class="form-group">
                           <input class="form-control form--control" type="email" name="email"
                               value="{{ old('email', auth()->user()->email) }}">
                           <span class="la la-envelope input-icon"></span>
                       </div>
                   </div><!-- end input-box -->
                   <div class="input-box col-lg-12">
                       <label class="label-text">Phone Number</label>
                       <div class="form-group">
                           <input class="form-control form--control" type="text" name="phone"
                               value="{{ old('phone', auth()->user()->phone) }}">
                           <span class="la la-phone input-icon"></span>
                       </div>
                   </div><!-- end input-box -->

                   <div class="input-box col-lg-12">
                       <label class="label-text">Address</label>
                       <div class="form-group">
                           <input class="form-control form--control" type="text" name="address"
                               value="{{ old('address', auth()->user()->address) }}">
                           <span class="la la-map-marker input-icon"></span>
                       </div>
                   </div><!-- end input-box -->

                   <div class="input-box col-lg-12">
                       <label class="label-text">Bio</label>
                       <div class="form-group">
                           <textarea class="form-control form--control user-text-editor pl-3" name="bio">{{ old('bio', auth()->user()->bio) }}</textarea>
                       </div>
                   </div><!-- end input-box -->
                   <div class="input-box col-lg-12 py-2">
                       <button class="btn theme-btn">Save Changes</button>
                   </div><!-- end input-box -->
               </div>
       </form>
   </div><!-- end setting-body -->
   </div><!-- end tab-pane -->
