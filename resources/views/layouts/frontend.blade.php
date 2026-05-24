<!DOCTYPE html>
<html>
<head>

    <title>Blog Website</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<head>

    <title>Blog Website</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

body {
    background: #f8fafc;
}

/* Modern Card Configurations */
.blog-card {
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.blog-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06) !important;
}

/* Fixed Layout Image */
.blog-image {
    height: 210px;
    width: 100%;
    object-fit: cover;
}

/* UI Copy & Typography Overhaul */
.blog-title {
    font-size: 20px;
    line-height: 1.4;
    font-weight: 700;
}

.blog-title a {
    transition: color 0.15s ease;
}

/* Ensures the entire card remains hover-reactive to links */
.blog-card:hover .blog-title a {
    color: #0d6efd; 
}

.blog-short-desc {
    font-size: 14px;
    line-height: 1.6;
    color: #64748b;
}

/* Pill Tag Styling */
.blog-tag {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 50px;
    margin-right: 6px;
    margin-bottom: 6px;
    color: #3b82f6;
    background: #eff6ff;
    font-size: 13px;
    font-weight: 500;
}

/* Meta Line Alignment Rules */
.writer-name {
    font-size: 14px;
    color: #1e40af;
    font-weight: 600;
}

.publish-date {
    color: #64748b;
    font-size: 12px;
}

/* Layout Padding Adjustments */
.card-body {
    padding: 24px !important;
}

.border-top-light {
    border-top: 1px solid #f1f5f9;
}

.tag-container {
    z-index: 2;
    position: relative;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="/">
Blog Website
</a>

<form action="/search">

<input type="text" name="search" class="form-control" placeholder="Search blogs..." value="{{ request('search') }}">

</form>

</div>

</nav>

<div class="container py-5">

@yield('content')

</div>

</body>
</html>