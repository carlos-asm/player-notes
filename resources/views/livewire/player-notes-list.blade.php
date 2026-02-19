<div>
    @if($this->canAddNote())
        <form wire:submit="save" class="mb-6">
            <div class="space-y-2">
                <label for="content" class="block text-sm font-medium text-gray-700">
                    Add Note
                </label>
                <textarea
                    id="content"
                    wire:model="content"
                    rows="3"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Enter your note..."
                    maxlength="{{ \App\Models\PlayerNote::MAX_CONTENT_LENGTH }}"
                ></textarea>
                @error('content')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500">
                    {{ strlen($content) }}/{{ \App\Models\PlayerNote::MAX_CONTENT_LENGTH }} characters
                </p>
            </div>
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="mt-3 inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="save">Add Note</span>
                <span wire:loading wire:target="save">Saving...</span>
            </button>
        </form>
    @endif

    <div class="space-y-4">
        <h2 class="text-lg font-semibold text-gray-900">Player Notes History</h2>

        @forelse($this->notes as $note)
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between text-sm text-gray-500 mb-2">
                    <span class="font-medium text-gray-900">{{ $note->author?->name ?? 'Unknown' }}</span>
                    <span>{{ $note->created_at->format('M d, Y H:i') }}</span>
                </div>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $note->content }}</p>
            </div>
        @empty
            <p class="text-gray-500 italic">No notes yet.</p>
        @endforelse
    </div>
</div>
