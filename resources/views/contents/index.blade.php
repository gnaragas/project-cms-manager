@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Contents for {{ $project->name }}</h1>
        <a href="{{ route('contents.create', $project) }}" class="btn btn-success mb-3">Add Content</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Blade Path</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contents as $content)
                    <tr>
                        <td>{{ $content->name }}</td>
                        <td>{{ $content->blade_path }}</td>
                        <td>
                            <a href="{{ route('contents.edit', [$project, $content]) }}"
                                class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('contents.destroy', [$project, $content]) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this content?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
