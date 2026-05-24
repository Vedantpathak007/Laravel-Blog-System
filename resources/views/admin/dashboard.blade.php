@extends('layouts.admin')

@section('content')

<h1 class="mb-4">
Admin Dashboard
</h1>

<div class="row">

<div class="col-md-4">

<div class="card shadow border-0">

<div class="card-body">

<h3>
Blogs
</h3>

<a href="/admin/blogs" class="btn btn-dark">
Manage Blogs
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow border-0">

<div class="card-body">

<h3>
Categories
</h3>

<a href="/admin/categories" class="btn btn-dark">
Manage Categories
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow border-0">

<div class="card-body">

<h3>
Tags
</h3>

<a href="/admin/tags" class="btn btn-dark">
Manage Tags
</a>

</div>

</div>

</div>

</div>

@endsection