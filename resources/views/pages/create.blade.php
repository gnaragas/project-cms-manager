@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>{{ isset($page) ? 'Edit' : 'Create' }} Page for {{ $project->name }}</h1>

        <form action="{{ isset($page) ? route('pages.update', [$project, $page]) : route('pages.store', $project) }}"
            method="POST">
            @csrf
            @if (isset($page))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="{{ $page->title ?? old('title') }}">
            </div>

            <div class="mb-3">
                <label>Content</label>
                <textarea name="content" class="form-control" rows="10">{{ $page->content ?? old('content') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($page) ? 'Update' : 'Create' }}</button>
        </form>
    </div>
@endsection
