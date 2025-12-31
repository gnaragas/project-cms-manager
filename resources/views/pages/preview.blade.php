<div class="space-y-6">
    <h1 class="text-2xl font-bold">
        {{ $data['title'] ?? 'Untitled Page' }}
    </h1>

    @forelse ($data['content'] ?? [] as $section)
        <div class="border rounded-lg p-5 bg-white">
            <div class="text-sm text-gray-500 mb-2">
                Section: {{ strtoupper($section['type']) }}
            </div>

            @if (!empty($section['data']['headline']))
                <h2 class="text-lg font-semibold">
                    {{ $section['data']['headline'] }}
                </h2>
            @endif

            @if (!empty($section['data']['subtext']))
                <p class="text-gray-600 mt-1">
                    {{ $section['data']['subtext'] }}
                </p>
            @endif
        </div>
    @empty
        <p class="text-gray-400 italic">
            No sections added yet.
        </p>
    @endforelse
</div>
