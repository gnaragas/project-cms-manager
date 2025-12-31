<!DOCTYPE html>
<html>

<head>
    <title>{{ $page->title }}</title>
</head>

<body>

    @include('client.partials.header')

    <main>
        @foreach ($page->content ?? [] as $section)
            @includeIf('client.sections.' . $section['type'], ['data' => $section['data']])
        @endforeach
    </main>

    @include('client.partials.footer')

</body>

</html>
