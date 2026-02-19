<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('players.index') }}" wire:navigate class="text-indigo-600 hover:text-indigo-900 text-sm">← {{ __('Back to list') }}</a>
        <h2 class="text-2xl font-bold text-gray-900 mt-2">{{ __('Edit Player') }}: {{ $player->name }}</h2>
    </div>

    <form wire:submit="save" class="space-y-6 max-w-xl">
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" wire:model="name" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" wire:model="email" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('New Password (leave blank to keep current)')" />
            <x-text-input id="password" type="password" wire:model="password" class="mt-1 block w-full" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex gap-3">
            <x-primary-button>{{ __('Update Player') }}</x-primary-button>
            <a href="{{ route('players.index') }}" wire:navigate>
                <x-secondary-button type="button">{{ __('Cancel') }}</x-secondary-button>
            </a>
        </div>
    </form>
    </div>
</div>
