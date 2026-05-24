@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-4">

<h2>
Categories
</h2>

<a href="/admin/categories/create"
class="btn btn-dark">

Add Category

</a>

</div>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Name</th>
<th>Action</th>

</tr>

@forelse($categories as $category)

<tr>

<td>{{ $category->id }}</td>

<td>{{ $category->name }}</td>

<td>

<form action="/admin/categories/{{ $category->id }}"
method="POST">

@csrf
@method('DELETE')

<button class="btn btn-danger">
Delete
</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="3" class="text-center">

No Categories Found

</td>

</tr>

@endforelse

</table>

@endsection