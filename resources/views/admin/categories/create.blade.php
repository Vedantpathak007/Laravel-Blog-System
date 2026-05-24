@extends('layouts.admin')

@section('content')

<h2>Create Category</h2>

<form action="/admin/categories" method="POST">

@csrf

<div class="mb-3">

<label>Name</label>

<input type="text"
name="name"
class="form-control">

</div>

<button class="btn btn-dark">
Create Category
</button>

</form>

@endsection