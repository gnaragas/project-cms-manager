@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Menus for {{ $project->name }}</h1>
        <a href="{{ route('menus.create', $project) }}" class="btn btn-success mb-3">Add Menu</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Blade Path</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $menu)
                    <tr>
                        <td>{{ $menu->name }}</td>
                        <td>{{ $menu->blade_path }}</td>
                        <td>
                            <a href="{{ route('menus.edit', [$project, $menu]) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('menus.destroy', [$project, $menu]) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this menu?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
