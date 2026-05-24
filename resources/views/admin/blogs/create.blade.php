@extends('layouts.admin')

@section('content')

<div class="container">

<h2 class="mb-4">

{{ isset($blog) ? 'Edit Blog' : 'Create Blog' }}

</h2>
@if ($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach ($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif
<form

action="{{ isset($blog) ? '/admin/blogs/'.$blog->id : '/admin/blogs' }}"

method="POST"

enctype="multipart/form-data">

@csrf

@if(isset($blog))
@method('PUT')
@endif


<div class="mb-3">

<label>Title</label>

<input
type="text"
name="title"
value="{{ old('title', $blog->title ?? '') }}"
class="form-control">

</div>
<div class="mb-3">

<label>Writer Name</label>

<input
type="text"
name="writer_name"
value="{{ old('writer_name', $blog->writer_name ?? '') }}"
class="form-control">

</div>
<div class="mb-3">

<label>Short Description</label>

<textarea
name="short_description"
rows="3"
class="form-control">{{ old('short_description', $blog->short_description ?? '') }}</textarea>

</div>
<div class="mb-3">

<label>Description</label>

<textarea
name="description"
id="editor"
rows="8"
class="form-control">{{ old('description', $blog->description ?? '') }}</textarea>

</div>


<div class="mb-3">

<label>Featured Image</label>

<input
type="file"
name="featured_image"
class="form-control">

</div>


@if(isset($blog))

<div class="mb-3">

<img
src="/uploads/{{ $blog->featured_image }}"
width="150">

</div>

@endif


<div class="mb-3">

<label>Category</label>

<select
name="category_id"
class="form-control">

@foreach($categories as $category)

<option
value="{{ $category->id }}"

{{ old('category_id', $blog->category_id ?? '') == $category->id ? 'selected' : '' }}>

{{ $category->name }}

</option>

@endforeach

</select>

</div>


<div class="mb-3">

<label class="mb-3">
Tags
</label>

<div class="d-flex flex-wrap gap-3">

@foreach($tags as $tag)

<div class="form-check">

<input
class="form-check-input"
type="checkbox"
name="tags[]"
value="{{ $tag->id }}"
id="tag{{ $tag->id }}"

@if(isset($blog) && $blog->tags->contains($tag->id))
checked
@endif
>

<label
class="form-check-label"
for="tag{{ $tag->id }}">

{{ $tag->name }}

</label>

</div>

@endforeach

</div>

</div>


<button class="btn btn-dark">

{{ isset($blog) ? 'Update Blog' : 'Create Blog' }}

</button>

</form>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>

ClassicEditor
.create(document.querySelector('#editor'))
.catch(error => {
    console.error(error);
});

</script>

</div>

@endsection