<div x-data="{ formState: @entangle('formState') }" class="space-y-4">

    <h1 class="text-2xl font-bold" x-text="formState.title || '{{ $record->title }}'"></h1>
    <p>Status: <span x-text="formState.status || '{{ $record->status }}'"></span></p>

    <template x-for="(section, index) in formState.content || {{ json_encode($record->content ?? []) }}"
        :key="index">
        <div class="p-4 border rounded" x-show="section.type">
            <template x-if="section.type === 'hero'">
                <div class="bg-blue-100 p-4 rounded">
                    <h2 x-text="section.data?.headline"></h2>
                    <p x-text="section.data?.subtext"></p>
                </div>
            </template>

            <template x-if="section.type === 'text'">
                <div class="bg-gray-100 p-4 rounded">
                    <p x-text="section.data?.subtext"></p>
                </div>
            </template>

            <template x-if="section.type === 'image'">
                <div>
                    <img :src="section.data?.image ? '/storage/' + section.data.image : ''" class="max-w-full h-auto" />
                </div>
            </template>
        </div>
    </template>

</div>
