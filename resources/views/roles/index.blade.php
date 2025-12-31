@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Roles for {{ $project->name }}</h1>
        <a href="{{ route('roles.create', $project) }}" class="btn btn-success mb-3">Add Role</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Permissions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr>
                        <td>{{ $role->name }}</td>
                        <td>{{ implode(', ', $role->permissions->pluck('key')->toArray()) }}</td>
                        <td>
                            <a href="{{ route('roles.edit', [$project, $role]) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('roles.destroy', [$project, $role]) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this role?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
