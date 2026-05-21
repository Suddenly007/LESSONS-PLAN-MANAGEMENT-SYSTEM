@extends('layouts.app1')

@section('content')
<div class="container">

    <div class="mb-3">
        <h4>Teacher Surveys</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Teacher</th>
                            <th>Ease of Use</th>
                            <th>Performance</th>
                            <th>Usefulness</th>
                            <th>Feedback</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($surveys as $survey)

                        <tr>
                            <td>{{ $survey->id }}</td>

                            <td>{{ $survey->user->name }}</td>

                            <td>{{ $survey->ease_of_use }}/5</td>

                            <td>{{ $survey->system_performance }}/5</td>

                            <td>{{ $survey->usefulness }}/5</td>

                            <td>

    @if($survey->feedback)

        <button class="btn btn-sm btn-outline-secondary"
                data-bs-toggle="modal"
                data-bs-target="#feedback{{ $survey->id }}">
            View Feedback
        </button>

        <!-- Modal -->
        <div class="modal fade"
             id="feedback{{ $survey->id }}"
             tabindex="-1">

            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            Survey Feedback
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body">
                        {{ $survey->feedback }}
                    </div>

                </div>
            </div>

        </div>

    @else

        <span class="text-muted">
            No feedback
        </span>

    @endif

</td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $surveys->links() }}
    </div>

</div>
@endsection