@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Header -->
    <div class="mb-4">
        <h3>Teacher Dashboard</h3>
        <p class="text-muted">Welcome back, {{ auth()->user()->name }}</p>
    </div>

    <!-- Stats Cards -->
    <div class="row">

        <div class="col-md-4">
    <div class="card text-white bg-primary mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">My Lessons</h5>
            <h3>{{ $myLessons }}</h3>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card text-white bg-success mb-3 shadow-sm">
        <div class="card-body">Reviewed Lessons</h5>
            <h3>{{ $approvedLessons }}</h3>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card text-white bg-warning mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Pending Reviews</h5>
            <h3>{{ $pendingLessons }}</h3>
        </div>
    </div>
</div>

<!--<div class="col-md-3">
    <div class="card text-white bg-danger mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Rejected Lessons</h5>
            <h3>{{ $rejectedLessons }}</h3>
        </div>
    </div>
</div> -->

    <!-- Quick Actions -->
    <div class="card shadow-sm mt-4">
        <div class="card-body">

            <h5>Quick Actions</h5>

            <a href="/teacher/lessons/create" class="btn btn-primary me-2">
                + Create Lesson Plan
            </a>

            <a href="/teacher/lessons" class="btn btn-secondary me-2">
                View My Lessons
            </a>

            <a href="/teacher/survey" class="btn btn-info text-white">
                 In-system Surveys
            </a>

        </div>
    </div>

</div>
@endsection
