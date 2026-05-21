@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h4>My Lesson Plans</h4>

        <a href="{{ route('teacher.lessons.create') }}" class="btn btn-secondary">
            + Create Lesson
        </a>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Subject</th>
                            <th>Class</th>
                            <th>PDF</th>
                            <th>Actions</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <!--<th>Rating</th> -->
                            
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td>{{ $plan->id }}</td>
                                <td>{{ $plan->title }}</td>
                                <td>{{ $plan->subject }}</td>
                                <td>{{ $plan->class }}</td>

                                <!-- PDF -->
                                <td>
                                    @if($plan->pdf_path)
                                        <a href="{{ asset('storage/'.$plan->pdf_path) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    @else
                                        <span class="text-muted">No file</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('teacher.lessons.edit', $plan->id) }}"
                                           class="btn btn-sm btn-primary">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('teacher.lessons.delete', $plan->id) }}"
                                              onsubmit="return confirm('Delete this lesson?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                                <!-- Status -->
                                <td>
                                    @if($plan->status == 'approved')
                                        <span class="badge bg-success">Confirmed</span>
                                    @elseif($plan->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>

                               <td>
                                            @if($plan->feedback)
                                            <button class="btn btn-sm btn-outline-secondary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#feedback{{ $plan->id }}">
                                                View Feedback
                                            </button>

                                            <div class="modal fade"
                                                 id="feedback{{ $plan->id }}"
                                                 tabindex="-1">
                                            <div class="modal-dialog">
                                            <div class="modal-content">

                                            <div class="modal-header">
                                            <h5>Feedback</h5>
                                            </div>

                                            <div class="modal-body">
                                            {{ $plan->feedback }}
                                            </div>

                                            </div>
                                            </div>
                                            </div>

                                            @else
                                            <span class="text-muted">
                                            No feedback yet
                                            </span>
                                            @endif
                             </td>

                                            <!--<td>
                                                    @if($plan->rating)
                                                        @for($i=1; $i<=5; $i++)
                                                            @if($i <= $plan->rating)
                                                                ⭐
                                                            @else
                                                                ☆
                                                            @endif
                                                        @endfor
                                                    @else
                                                        <span class="text-muted">Not rated</span>
                                                    @endif
                                                    </td>-->

                                <!-- Actions -->
                                

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No lesson plans found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $plans->links() }}
    </div>

</div>
@endsection