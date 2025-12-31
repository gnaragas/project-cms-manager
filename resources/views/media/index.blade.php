@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Media for {{ $project->name }}</h1>

        <form action="{{ route('project.media.store', $project) }}" method="POST" enctype="multipart/form-data" class="mb-3">
            @csrf
            <input type="file" name="file" required>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>File</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($media as $m)
                    <tr>
                        <td>{{ $m->path }}</td>
                        <td>{{ $m->type }}</td>
                        <td>
                            <form action="{{ route('project.media.destroy', [$project, $m]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this file?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
