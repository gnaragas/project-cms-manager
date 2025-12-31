@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Footers for {{ $project->name }}</h1>
        <a href="{{ route('footers.create', $project) }}" class="btn btn-success mb-3">Add Footer</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Blade Path</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($footers as $footer)
                    <tr>
                        <td>{{ $footer->name }}</td>
                        <td>{{ $footer->blade_path }}</td>
                        <td>
                            <a href="{{ route('footers.edit', [$project, $footer]) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('footers.destroy', [$project, $footer]) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this footer?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
