@extends('admin.template')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4">Admin Dashboard</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Manager Name</th>
                <th>Email</th>
                <th>Total Users</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($managers as $manager)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $manager->first_name }} {{ $manager->last_name }}</td>
                    <td>{{ $manager->email }}</td>
                    <td>
                    @if($manager->managedUsers->count())
                        <ul>
                            @foreach($manager->managedUsers as $user)
                                <li>{{ $user->first_name }} ({{ $user->email }})</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-muted">No users</span>
                    @endif
                </td>
                </tr>
            @endforeach
            
        </tbody>
    </table>

</div>
@endsection
