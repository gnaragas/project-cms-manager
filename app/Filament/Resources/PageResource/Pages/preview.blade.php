<div class="border rounded-lg p-4 bg-white">
    <h3 class="text-lg font-bold mb-3">Live Preview</h3>

    @php
        $state = $this->getRecord();
    @endphp

    @if ($state)
        <iframe src="{{ route('pages.show', $state) }}" class="w-full h-[600px] border rounded"></iframe>
    @else
        <p class="text-gray-500">Save page to preview</p>
    @endif
</div>
