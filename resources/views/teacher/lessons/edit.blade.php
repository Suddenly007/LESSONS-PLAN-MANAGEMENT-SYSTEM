@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Header -->
    <div class="mb-3">
        <h4>Edit Lesson Plan</h4>
    </div>

    <!-- Form -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('teacher.lessons.update', $plan->id) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text"
                           name="title"
                           value="{{ $plan->title }}"
                           class="form-control"
                           required>
                </div>

                <!-- Subject -->
                <div class="mb-3">
                    <label>Subject</label>
                    <input type="text"
                           name="subject"
                           value="{{ $plan->subject }}"
                           class="form-control">
                </div>

                <!-- Class -->
                <div class="mb-3">
                    <label>Class</label>
                    <input type="text"
                           name="class"
                           value="{{ $plan->class }}"
                           class="form-control">
                </div>

                <!-- Current PDF -->
                <div class="mb-3">
                    <label>Current PDF</label><br>

                    @if($plan->pdf_path)
                        <a href="{{ asset('storage/'.$plan->pdf_path) }}"
                           target="_blank"
                           class="btn btn-sm btn-outline-primary">
                            View Current PDF
                        </a>
                    @else
                        <span class="text-muted">No file uploaded</span>
                    @endif
                </div>

                <!-- Upload New PDF -->
                <div class="mb-3">
                    <label>Replace PDF (optional)</label>
                    <input type="file" name="pdf" class="form-control">
                </div>

                <!-- Buttons -->
                <button class="btn btn-success">
                    Update Lesson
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
