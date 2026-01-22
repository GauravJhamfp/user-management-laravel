@extends('manager.template')
@section('content')
<div class="container mt-5">
    <h3 class="mb-4">Users List</h3>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('users.create.form') }}" class="btn btn-primary mb-3">Add User</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Images</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $key => $user)
            <tr>
                <td>{{ ++$key }}</td>
                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->mobile ? $user->mobile : '-' }}</td>
                <td>@if($user->profile_image)
                        <img src="{{ asset('uploads/users/' . $user->profile_image) }}"
                            alt="Profile"
                            width="60"
                            height="60"
                            style="object-fit: cover; border-radius: 50%;">
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ route('users.edit.form', ['id' => $user->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('users.delete', ['id' => $user->id]) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No users found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
