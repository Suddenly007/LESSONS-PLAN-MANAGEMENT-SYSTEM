@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Header -->
    <div class="mb-3">
        <h4>Create Lesson Plan</h4>
    </div>

    <!-- Form -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('teacher.lessons.store') }}"
                  enctype="multipart/form-data">

                @csrf

                <!-- Title -->
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="Enter lesson title"
                           required>
                </div>

                <!-- Subject -->
                <div class="mb-3">
                    <label>Subject</label>
                    <input type="text"
                           name="subject"
                           class="form-control"
                           placeholder="Enter subject"
                           required>
                </div>

                <!-- Class -->
                <div class="mb-3">
                    <label>Class</label>
                    <input type="text"
                           name="class"
                           class="form-control"
                           placeholder="Enter class"
                           required>
                </div>

                <!-- Upload PDF -->
                <div class="mb-3">
                    <label>Upload PDF</label>
                    <input type="file"
                           name="pdf"
                           class="form-control">
                </div>

                <!-- Buttons -->
                <button class="btn btn-primary">
                    Save Lesson
                </button>

                <a href="{{ route('teacher.lessons') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
