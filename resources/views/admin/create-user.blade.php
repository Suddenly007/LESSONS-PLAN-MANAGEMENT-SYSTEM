@extends('layouts.app1')

@section('content')
<div class="container">

    <!-- Header -->
    <div class="mb-3">
        <h4>Create New User</h4>
    </div>

    <!-- Form -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.store.user') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Enter full name"
                           required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Enter email"
                           required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter password"
                           required>
                </div>

                <!-- Role -->
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="head">Head Teacher</option>
                        <option value="teacher">Teacher</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <!-- Buttons -->
                <button class="btn btn-success">
                    Create User
                </button>

                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>
@endsection