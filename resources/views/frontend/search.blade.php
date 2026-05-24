@extends('layouts.frontend')

@section('content')

<div class="container">

<h2 class="mb-5">

Search Results

</h2>


@if($blogs->count() > 0)

<div class="row">

@foreach($blogs as $blog)

<div class="col-lg-4 col-md-6 mb-4">

<div class="card border-0 shadow-sm h-100 blog-card">

<img
src="/uploads/{{ $blog->featured_image }}"
class="card-img-top blog-image">

<div class="card-body d-flex flex-column">

<h3 class="blog-title">

{{ $blog->title }}

</h3>


<p class="blog-short-desc">

{{ $blog->short_description }}

</p>


<div class="d-flex justify-content-between align-items-center mt-auto">

<div>

<h6 class="writer-name mb-1">

{{ $blog->writer_name }}

</h6>

<p class="publish-date mb-0">

{{ \Carbon\Carbon::parse($blog->publish_date)->format('F d, Y') }}

</p>

</div>

<a
href="/blog/{{ $blog->slug }}"
class="read-more-btn">

Read More

</a>

</div>

</div>

</div>

</div>

@endforeach

</div>

@else

<div class="text-center py-5">

<h3>
No Blogs Found
</h3>

</div>

@endif


<div class="mt-5">

{{ $blogs->links() }}

</div>

</div>

@endsection