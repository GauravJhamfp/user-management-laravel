@extends('manager.template')
@section('content')
<div class="container mt-5">
    <h3 class="mb-4">Edit User</h3>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('users.edit', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $user->first_name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $user->last_name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $user->mobile) }}">
        </div>

        <div class="mb-3">
        <label>Profile Image</label>
        <input type="file" name="profile_image" class="form-control">
    </div>

    @if($user->profile_image)
        <div class="mb-3">
            <p>Current Image:</p>
            <img src="{{ asset('uploads/users/'.$user->profile_image) }}"
                 width="80">
        </div>
    @endif
        <button type="submit" class="btn btn-primary">Update Users</button>
        <a href="{{ route('users.list') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
