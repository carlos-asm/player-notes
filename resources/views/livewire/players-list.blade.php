<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Players') }}
            </h2>

            @can('players.manage')
                <a href="{{ route('players.create') }}"
                   wire:navigate
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 rounded-md
                          text-xs font-semibold text-white uppercase tracking-widest
                          hover:bg-indigo-500 focus:outline-none focus:ring-2
                          focus:ring-indigo-500 focus:ring-offset-2 transition">
                    {{ __('New Player') }}
                </a>
            @endcan
        </div>

        <!-- Flash message -->
        @if (session('message'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                {{ session('message') }}
            </div>
        @endif

        <!-- Table -->
        <div class="bg-white shadow-md sm:rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Email') }}</th>
                            @can('player-notes.create')
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">{{ __('Actions') }}</th>
                            @endcan
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($players as $player)
                            <tr class="hover:bg-gray-50 transition duration-150">

                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $player->id }}
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $player->name }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $player->email }}
                                </td>
                                @can('player-notes.create')
                                    <td class="px-6 py-4 text-right text-sm">
                                        <div class="flex justify-end items-center gap-2">
                                            <!-- Notes -->
                                            <a href="{{ route('player-notes.show', $player) }}"
                                            wire:navigate
                                            class="inline-flex items-center px-3 py-1.5
                                                    text-xs font-semibold rounded-md
                                                    bg-emerald-600 text-white
                                                    hover:bg-emerald-500
                                                    focus:outline-none focus:ring-2 focus:ring-emerald-400
                                                    transition">
                                                {{ __('Notes') }}
                                            </a>

                                            @can('players.manage')

                                                <!-- Edit -->
                                                <a href="{{ route('players.edit', $player) }}"
                                                wire:navigate
                                                class="inline-flex items-center px-3 py-1.5
                                                        text-xs font-semibold rounded-md
                                                        bg-indigo-600 text-white
                                                        hover:bg-indigo-500
                                                        focus:outline-none focus:ring-2 focus:ring-indigo-400
                                                        transition">
                                                    {{ __('Edit') }}
                                                </a>

                                                <!-- Delete -->
                                                <button
                                                    wire:click="delete({{ $player->id }})"
                                                    wire:confirm="{{ __('Are you sure you want to delete this player?') }}"
                                                    wire:loading.attr="disabled"
                                                    class="inline-flex items-center px-3 py-1.5
                                                        text-xs font-semibold rounded-md
                                                        bg-red-600 text-white
                                                        hover:bg-red-500
                                                        focus:outline-none focus:ring-2 focus:ring-red-400
                                                        transition disabled:opacity-50">

                                                    <span wire:loading.remove>
                                                        {{ __('Delete') }}
                                                    </span>

                                                    <span wire:loading>
                                                        Deleting...
                                                    </span>

                                                </button>

                                            @endcan

                                        </div>
                                    </td>
                                @endcan
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    {{ __('No players found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            @if($players->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $players->links() }}
                </div>
            @endif

        </div>
    </div>
</div>
