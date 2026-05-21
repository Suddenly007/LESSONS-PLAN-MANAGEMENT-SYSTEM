@extends('layouts.app2')

@section('content')
<div class="container">

    <!-- Header -->
    <div class="mb-3">
        <h4>Lesson Approval Panel</h4>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Teacher</th>
                            <th>Subject</th>
                            <th>Class</th>
                            <th>PDF</th>
                            <th>Status</th>
                           <!-- <th>Rate</th> -->
                            <th>Feedback</th>
                            <th>Review</th>
                            
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($plans as $plan)
                        <tr>
                            <td>{{ $plan->id }}</td>

                            <td>{{ $plan->title }}</td>

                            <td>
                                {{ $plan->user->name }}
                            </td>

                            <td>{{ $plan->subject }}</td>

                            <td>{{ $plan->class }}</td>


                            <!-- PDF -->
                            <td>
                                @if($plan->pdf_path)
                                    <a href="{{ asset('storage/'.$plan->pdf_path) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        View PDF
                                    </a>
                                @else
                                    <span class="text-muted">
                                        No file
                                    </span>
                                @endif
                            </td>


                            <!-- Status -->
                            <td>
                                @if($plan->status=='pending')
                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                @elseif($plan->status=='approved')
                                    <span class="badge bg-primary">
                                        Confirmed
                                    </span>

                                @else
                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>
                                @endif
                            </td>


                            <!-- Review + Feedback -->
                            

                                             <!--<td>

                                 <form id="rateForm{{ $plan->id }}"
                                      method="POST"
                                      action="{{ route('head.lessons.rate',$plan->id) }}">
                                    @csrf

                                    <select name="rating"
                                            class="form-select form-select-sm"
                                            onchange="document.getElementById('rateForm{{ $plan->id }}').submit();">

                                        <option value="">Rate</option>

                                        @for($i=1; $i<=5; $i++)
                                            <option value="{{ $i }}"
                                                {{ $plan->rating == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor

                                    </select>

                                </form> 

                            </td>-->

                                            <td>

                                    <form method="POST"
                                          action="{{ route('head.lessons.feedback',$plan->id) }}">
                                        @csrf

                                        <textarea name="feedback"
                                                  class="form-control form-control-sm mb-2"
                                                  rows="2"
                                                  placeholder="Write feedback...">{{ $plan->feedback }}</textarea>

                                        <button class="btn btn-secondary btn-sm">
                                            Save
                                        </button>

                                    </form>

                                </td>

                                <td>
                                                @if($plan->status=='pending')

                                                    <div class="d-flex gap-1">

                                                        <form method="POST"
                                                              action="{{ route('head.lessons.approve',$plan->id) }}">
                                                            @csrf
                                                            <button class="btn btn-success btn-sm">
                                                                Review
                                                            </button>
                                                        </form>

                                                       <!-- <form method="POST"
                                                              action="{{ route('head.lessons.reject',$plan->id) }}">
                                                            @csrf
                                                            <button class="btn btn-danger btn-sm">
                                                                Reject
                                                            </button>
                                                        </form> -->

                                                    </div>

                                                @else
                                                    <span class="text-muted">Reviewed</span>
                                                @endif
                                            </td>

                               

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No lesson plans found
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        {{ $plans->links() }}
    </div>

</div>
@endsection