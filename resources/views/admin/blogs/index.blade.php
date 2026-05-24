@extends('layouts.admin')

@section('content')

<a href="/admin/blogs/create" class="btn btn-primary mb-3">
Add Blog
</a>

<table class="table">

<tr>
    <th>Image</th>
    <th>Title</th>
    <th>Action</th>
</tr>

@foreach($blogs as $blog)

<tr>

<td>
<img src="/uploads/{{ $blog->featured_image }}" width="80">
</td>

<td>
{{ $blog->title }}
</td>

<td>

<a href="/admin/blogs/{{ $blog->id }}/edit"
class="btn btn-warning">
Edit
</a>

<form action="/admin/blogs/{{ $blog->id }}"
method="POST">

@csrf
@method('DELETE')

<button class="btn btn-danger">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</table>

{{ $blogs->links() }}

@endsection