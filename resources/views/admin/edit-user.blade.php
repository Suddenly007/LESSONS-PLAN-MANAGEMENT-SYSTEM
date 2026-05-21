@extends('layouts.app1')

@section('content')
<div class="container">

    <h4>Edit User</h4>

    <form method="POST" action="{{ route('admin.update.user', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-2">
            <label>Name</label>
            <input type="text" name="name" value="{{ $user->name }}" class="form-control">
        </div>

        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="teacher" {{ $user->role == 'teacher' ? 'selected' : '' }}>Teacher</option>
                <option value="head" {{ $user->role == 'head' ? 'selected' : '' }}>Head Teacher</option>
            </select>
        </div>

        <button class="btn btn-success">Update User</button>

    </form>

</div>
@endsection