@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-4">

<h2>Tags</h2>

<a href="/admin/tags/create"
class="btn btn-dark">
Add Tag
</a>

</div>

<table class="table">

<tr>

<th>ID</th>
<th>Name</th>
<th>Action</th>

</tr>

@foreach($tags as $tag)

<tr>

<td>{{ $tag->id }}</td>

<td>{{ $tag->name }}</td>

<td>

<form action="/admin/tags/{{ $tag->id }}"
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

@endsection