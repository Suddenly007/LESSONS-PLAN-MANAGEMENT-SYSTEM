<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lesson Plan Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body{
font-family:Poppins,sans-serif;
}

.hero{
background: linear-gradient(135deg,#0d6efd,#1f3c88);
color:white;
padding:100px 0;
}

.hero h1{
font-size:52px;
font-weight:700;
}

.hero p{
font-size:20px;
opacity:.95;
}

.feature-card{
border:none;
border-radius:18px;
box-shadow:0 4px 20px rgba(0,0,0,.08);
transition:.3s;
}

.feature-card:hover{
transform:translateY(-6px);
}

.section-title{
font-weight:700;
margin-bottom:40px;
}

.stats{
background:#f8f9fa;
}

footer{
background:#212529;
color:#fff;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold" href="#">
Lesson Plan Management System
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navMenu">
<ul class="navbar-nav ms-auto">
<li class="nav-item">

<li class="nav-item ms-2">
<a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
Login
</a>
</li>
<li class="nav-item ms-2">
<a href="{{ route('register') }}" class="btn btn-light btn-sm">
Register
</a>
</li>
</ul>
</div>
</div>
</nav>


<!-- HERO -->
<section class="hero">
<div class="container">
<div class="row align-items-center">

<div class="col-md-6">
<h1>Smart Lesson Planning For Better Teaching</h1>

<p class="mt-4 mb-4">
A web-based platform for creating, reviewing and managing lesson plans for primary and secondary schools.
</p>

<a href="{{ route('login') }}" class="btn btn-light btn-lg me-3">
Get Started
</a>

</div>

<div class="col-md-6 text-center mt-4 mt-md-0">
<img src="Blog7.jpg"
class="img-fluid rounded shadow"
alt="system preview">
</div>

</div>
</div>
</section>


<!-- FEATURES -->
<section id="features" class="py-5">
<div class="container">

<h2 class="text-center section-title">
System Features
</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card feature-card p-4 h-100">
<h4>Lesson Plan Creation</h4>
<p>
Create structured lesson plans and upload PDF teaching materials.
</p>
</div>
</div>

<div class="col-md-4">
<div class="card feature-card p-4 h-100">
<h4>Review</h4>
<p>
Head teachers review and give feedback.
</p>
</div>
</div>

<div class="col-md-4">
<div class="card feature-card p-4 h-100">
<h4>Role Based Access</h4>
<p>
Separate dashboards for Admin, Teachers and Head Teachers.
</p>
</div>
</div>

</div>
</div>
</section>


<!-- STATS -->
<section class="stats py-5">
<div class="container text-center">
<div class="row">

<div class="col-md-3 mb-3">
<h2>100%</h2>
<p>Digital Planning</p>
</div>

<div class="col-md-3 mb-3">
<h2>Secure</h2>
<p>User Authentication</p>
</div>

<div class="col-md-3 mb-3">
<h2>Fast</h2>
<p>Approval Workflow</p>
</div>

<div class="col-md-3 mb-3">
<h2>Smart</h2>
<p>Education Support</p>
</div>

</div>
</div>
</section>


<!-- ABOUT -->
<section id="about" class="py-5">
<div class="container">
<div class="row align-items-center">




</div>
</div>
</section>





<!-- FOOTER -->
<footer id="contact" class="py-4 text-center">
<div class="container">
<p class="mb-1">
© {{ date('Y') }} Lesson Plan Management System
</p>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>