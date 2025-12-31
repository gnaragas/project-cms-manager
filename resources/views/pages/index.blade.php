@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Pages for {{ $project->name }}</h1>
        <a href="{{ route('pages.create', $project) }}" class="btn btn-success mb-3">Add Page</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pages as $page)
                    <tr>
                        <td>{{ $page->title }}</td>
                        <td>{{ $page->slug }}</td>
                        <td>{{ $page->status }}</td>
                        <td>
                            <a href="{{ route('pages.edit', [$project, $page]) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('pages.destroy', [$project, $page]) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this page?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
