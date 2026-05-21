@extends('layouts.app1')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <!-- Header -->
    <div class="row mb-3">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <h4 class="mb-0">All Users</h4>

            <a href="{{ route('admin.create.user') }}" class="btn btn-secondary">
                + Create New User
            </a>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>

                                <!-- Role Badge -->
                                <td>
                                    @if($user->role == 'admin')
                                        <span class="badge bg-primary">Admin</span>
                                    @elseif($user->role == 'teacher')
                                        <span class="badge bg-secondary">Teacher</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Head Teacher</span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="d-flex gap-1">

                                    <a href="{{ route('admin.edit.user', $user->id) }}"
                                       class="btn btn-sm btn-success">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.delete.user', $user->id) }}"
                                                 method="POST"
                                                        onsubmit="return confirm('Delete this user?')">

                                                     @csrf
                                                @method('DELETE')

                                        <button class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No users found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $users->links() }}
    </div>

</div>
@endsection