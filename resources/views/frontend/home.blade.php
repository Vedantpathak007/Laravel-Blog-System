@extends('layouts.frontend')

@php
    // Use fully-qualified class name where needed or import via PHP if necessary
    // (Blade @use is not valid) 
@endphp

@section('content')
<div class="container my-5">
    <div class="row g-4">
        @foreach($blogs as $blog)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 blog-card position-relative bg-white">
                    
                    <div class="blog-image-wrapper">
                        <img src="/uploads/{{ $blog->featured_image }}" 
                             class="card-img-top blog-image" 
                             alt="{{ $blog->title }}">
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        
                        <h3 class="blog-title mb-2">
                            <a href="/blog/{{ $blog->slug }}" class="text-decoration-none text-dark stretched-link">
                                {{ $blog->title }}
                            </a>
                        </h3>

                        <p class="blog-short-desc flex-grow-1 mb-4">
                            {{ \Illuminate\Support\Str::limit($blog->short_description, 130, '...') }}
                        </p>

                       @if($blog->tags && count($blog->tags) > 0)

<div class="mb-4 d-flex justify-content-between align-items-center">

    <div class="tag-container">

        @foreach($blog->tags as $tag)

            <span class="blog-tag">

                {{ $tag->name }}

            </span>

        @endforeach

    </div>


    <p class="publish-date mb-0">

        {{ \Carbon\Carbon::parse($blog->publish_date)->format('F d, Y') }}

    </p>

</div>

@endif

                       
                            
                           
                      

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $blogs->links() }}
    </div>
</div>
@endsection