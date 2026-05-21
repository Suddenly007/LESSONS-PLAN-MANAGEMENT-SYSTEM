@extends('layouts.app')

@section('content')
<div class="container">

    <div class="mb-3">
        <h4>System Evaluation Survey</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('teacher.survey.store') }}"
                  enctype="multipart/form-data">

                @csrf

                <!-- Ease of Use -->
                <div class="mb-3">
                    <label>Ease of Use (1-5)</label>

                    <select name="ease_of_use"
                            class="form-select">
                        @for($i=1;$i<=5;$i++)
                            <option value="{{ $i }}">
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- Performance -->
                <div class="mb-3">
                    <label>System Performance (1-5)</label>

                    <select name="system_performance"
                            class="form-select">
                        @for($i=1;$i<=5;$i++)
                            <option value="{{ $i }}">
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- Usefulness -->
                <div class="mb-3">
                    <label>Usefulness (1-5)</label>

                    <select name="usefulness"
                            class="form-select">
                        @for($i=1;$i<=5;$i++)
                            <option value="{{ $i }}">
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- Feedback -->
                <div class="mb-3">
                    <label>Additional Feedback</label>

                    <textarea name="feedback"
                              class="form-control"
                              rows="4"></textarea>
                </div>

                <button class="btn btn-sm btn-outline-secondary">
                    Submit Survey
                </button>

            </form>

        </div>
    </div>

</div>
@endsection