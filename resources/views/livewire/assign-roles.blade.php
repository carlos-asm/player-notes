<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" wire:navigate class="text-indigo-600 hover:text-indigo-900 text-sm">← {{ __('Back') }}</a>
            <h2 class="text-2xl font-bold text-gray-900 mt-2">{{ __('Assign Roles') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ __('Manage user roles: Admin (full access), Support (create notes), Player (view only)') }}</p>
        </div>

        @if (session('message'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">{{ session('message') }}</div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('User') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Email') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Current Role') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Assign Role') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        @if($user->roles->first()?->name === 'admin') bg-purple-100 text-purple-800
                                        @elseif($user->roles->first()?->name === 'support') bg-blue-100 text-blue-800
                                        @elseif($user->roles->first()?->name === 'player') bg-gray-100 text-gray-800
                                        @else bg-gray-100 text-gray-500
                                        @endif">
                                        {{ $user->roles->first()?->name ?? __('None') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <select wire:change="updateRole({{ $user->id }}, $event.target.value)"
                                        class="rounded-md border-gray-300 text-sm">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}" {{ $user->roles->first()?->name === $role->name ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
