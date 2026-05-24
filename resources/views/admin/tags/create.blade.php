@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
Create Tag
</h2>

<form action="/admin/tags" method="POST">

@csrf

<div class="mb-3">

<label>Tag Name</label>

<input type="text"
name="name"
class="form-control">

</div>

<button class="btn btn-dark">
Create Tag
</button>

</form>

@endsection