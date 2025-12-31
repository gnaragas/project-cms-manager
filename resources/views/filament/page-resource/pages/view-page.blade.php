<x-filament::page>
    <h1>{{ $record->title }}</h1>
    <p>Status: {{ $record->status }}</p>
    <div>
        {!! $record->content !!}
    </div>
</x-filament::page>
