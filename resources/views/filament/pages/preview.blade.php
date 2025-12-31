<div class="space-y-6">
    <h2 class="text-xl font-bold">
        {{ $data['title'] ?? 'Untitled Page' }}
    </h2>

    @foreach ($data['content'] ?? [] as $section)
        <div class="border rounded p-4">
            <strong>{{ strtoupper($section['type']) }}</strong>

            @if (isset($section['data']['headline']))
                <h3 class="font-semibold mt-2">
                    {{ $section['data']['headline'] }}
                </h3>
            @endif

            @if (isset($section['data']['subtext']))
                <p class="text-gray-600">
                    {{ $section['data']['subtext'] }}
                </p>
            @endif
        </div>
    @endforeach
</div>
