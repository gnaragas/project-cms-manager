@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>{{ isset($project) ? 'Edit' : 'Create' }} Project</h1>

        <form action="{{ isset($project) ? route('projects.update', $project) : route('projects.store') }}" method="POST">
            @csrf
            @if (isset($project))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ $project->name ?? old('name') }}">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">{{ $project->description ?? old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($project) ? 'Update' : 'Create' }}</button>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>{{ isset($project) ? 'Edit' : 'Create' }} Project</h1>

        <form action="{{ isset($project) ? route('projects.update', $project) : route('projects.store') }}" method="POST">
            @csrf
            @if (isset($project))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ $project->name ?? old('name') }}">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">{{ $project->description ?? old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($project) ? 'Update' : 'Create' }}</button>
        </form>
    </div>
@endsection
