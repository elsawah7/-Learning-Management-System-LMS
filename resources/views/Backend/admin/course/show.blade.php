@extends('Backend.admin.dashboard.master')

@section('content')
    <div class="page-content">
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Course',
            'subtitle' => 'Course-Details',
        ])

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <h6 class="mb-0 text-uppercase">VIEW COURSE</h6>
            <a href="{{ route('admin.course.index') }}" class="btn btn-primary">Back</a>
        </div>

        <div class="row">
            <!-- Left Column - Course Details -->
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Course Name</h6>
                            <p class="mb-0">
                                {{ $course->course_name ?? 'Powerful Business Writing: How to Write Concisely' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Course Title</h6>
                            <p class="mb-0">
                                {{ $course->course_title ?? 'A concise business writing course for punchy, professional and powerful writing – at work, at university, on your blog' }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Category</h6>
                            <p class="mb-0">{{ $course->category->name ?? 'Business' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Subcategory</h6>
                            <p class="mb-0">{{ $course->subcategory->name ?? 'All Business' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Instructor</h6>
                            <p class="mb-0">{{ $course->user->name ?? 'Josh Pritila' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Status</h6>
                            <p class="mb-0">{{ $course->status == 1 ? 'Active' : 'Inactive' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Selling Price</h6>
                            <p class="mb-0">${{ $course->selling_price ?? '' }}</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Discount Price</h6>
                            <p class="mb-0">${{ $course->discount_price ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Intro Video -->
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h6 class="mb-0">Intro Video</h6>
                    </div>
                    <div class="card-body">
                        @php
                            $videoUrl = $course->video_url ?? 'https://www.youtube.com/watch?v=example';
                            // Convert YouTube URL to embed format
                            if (strpos($videoUrl, 'youtube.com/watch?v=') !== false) {
                                $videoId = explode('watch?v=', $videoUrl)[1];
                                $videoId = explode('&', $videoId)[0];
                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                            } elseif (strpos($videoUrl, 'youtu.be/') !== false) {
                                $videoId = explode('youtu.be/', $videoUrl)[1];
                                $videoId = explode('?', $videoId)[0];
                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                            } else {
                                $embedUrl = $videoUrl;
                            }
                        @endphp
                        <div class="mb-3">
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $embedUrl }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                            </div>
                            <div class="mt-2 text-center">
                                <a href="{{ $videoUrl }}" target="_blank" class="btn btn-danger btn-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" viewBox="0 0 16 16"
                                        style="display: inline-block; margin-right: 5px;">
                                        <path
                                            d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.007 2.007 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.007 2.007 0 0 1-1.415-1.42c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31.4 31.4 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.007 2.007 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A99.788 99.788 0 0 1 7.858 2h.193zM6.4 5.209v4.818l4.157-2.408L6.4 5.209z" />
                                    </svg>
                                    Watch on YouTube
                                </a>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Resources</h6>
                            <p class="mb-0">{{ $course->resources ?? '4' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Certificate</h6>
                            <p class="mb-0">{{ $course->certificate ?? 'Yes' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
