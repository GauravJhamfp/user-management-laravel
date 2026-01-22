@extends('user.template')
<!-- @yield('title', 'Users Dashboard') -->

@section('content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>My Profile</h4>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>First Name</th>
                    <td>{{ $user->first_name }}</td>
                </tr>
                <tr>
                    <th>Last Name</th>
                    <td>{{ $user->last_name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Mobile</th>
                    <td>{{ $user->mobile ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Role</th>
                    <td>User</td>
                </tr>
                <tr>
                    <th>Profile Pic</th>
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
                </tr>
                <tr>
                    <th>Created At</th>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>

@endsection