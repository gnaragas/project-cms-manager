@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Dashboard</h1>
        <div class="row">
            <div class="col-md-3">
                <a href="{{ route('projects.index') }}" class="btn btn-primary w-100">Projects</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary w-100">Users</a>
            </div>
        </div>
    </div>
@endsection
