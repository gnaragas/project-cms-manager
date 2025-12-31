@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Users for {{ $project->name }}</h1>
        <a href="#" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->pivot->role->name ?? 'N/A' }}</td>
                        <td>
                            <form action="{{ route('project.users.destroy', [$project, $user]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Remove user?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
