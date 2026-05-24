@extends('layouts.frontend')

@section('content')
<!-- Silver Header Area (Center-Aligned Edge-to-Edge Container) -->
<div class="py-5 mb-5 text-center" style="background-color: #f1f3f5; border-bottom: 1px solid #dee2e6;">
    <div class="container px-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Blog Title -->
                <h1 class="display-4 fw-bold mb-3 text-dark">
                    {{ $blog->title }}
                </h1>
                
                <!-- Metadata Grid/Line -->
                <p class="text-secondary mb-4 fs-6 text-uppercase tracking-wider">
                    <span class="fw-semibold">By {{ $blog->writer_name }}</span>
                    <span class="mx-2 text-muted">|</span>
                    <span>{{ \Carbon\Carbon::parse($blog->publish_date)->format('M d, Y') }}</span>
                </p>

                <!-- Short Description / Lead Subtitle -->
                <p class="lead text-muted fs-5 mb-4 max-w-xl mx-auto">
                    {{ $blog->short_description }}
                </p>
                
                <!-- Full-Width Featured Image Container -->
                <div class="shadow-sm rounded overflow-hidden mt-2 mx-auto" style="max-width: 900px;">
                    <img src="/uploads/{{ $blog->featured_image }}" 
                         alt="{{ $blog->title }}"
                         class="w-100 d-block" 
                         style="height: auto; max-height: 500px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Blog Content Area (Full Spread & Justified Alignment) -->
<div class="container px-4 mb-5">
    <div class="row justify-content-center">
        <!-- Changed from 'text-center' to 'text-justify' and full spread style -->
        <div class="col-lg-8 fs-5 lh-lg text-secondary blog-rich-text" style="text-align: justify; text-justify: inter-word;">
            {!! $blog->description !!}
        </div>
    </div>
</div>
@endsection