@extends('layouts.app')

@section('content')
    <h1>{{ $page->title }}</h1>

    @foreach ($page->content as $section)
        @if ($section['type'] === 'hero')
            <section>
                <h2>{{ $section['data']['headline'] ?? '' }}</h2>
                <p>{{ $section['data']['subtext'] ?? '' }}</p>
            </section>
        @elseif($section['type'] === 'text')
            <section>
                <p>{{ $section['data']['body'] ?? '' }}</p>
            </section>
        @elseif($section['type'] === 'cta')
            <section>
                <strong>{{ $section['data']['headline'] ?? '' }}</strong>
                <p>{{ $section['data']['subtext'] ?? '' }}</p>
            </section>
        @endif
    @endforeach
@endsection
