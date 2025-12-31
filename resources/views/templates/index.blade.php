@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Layouts for {{ $project->name }}</h1>
        <a href="{{ route('layouts.create', $project) }}" class="btn btn-success mb-3">Add Layout</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Blade Path</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($layouts as $layout)
                    <tr>
                        <td>{{ $layout->name }}</td>
                        <td>{{ $layout->blade_path }}</td>
                        <td>
                            <a href="{{ route('layouts.edit', [$project, $layout]) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('layouts.destroy', [$project, $layout]) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this layout?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
