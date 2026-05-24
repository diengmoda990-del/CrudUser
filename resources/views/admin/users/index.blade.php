<x-admin-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Liste des utilisateurs') }}
        </h2>
    </x-slot>

    {{-- Message succès --}}
    @if (session('status') === 'profile-updated')
        <div class="max-w-7xl mx-auto mt-4 px-6">
            <div class="p-4 text-green-800 bg-green-100 border border-green-300 rounded-lg shadow-sm">
                ✅ Profil mis à jour avec succès
            </div>
        </div>
     @endif
        {{-- Message Flash --}}
    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 border border-green-300 text-green-800 shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl overflow-hidden">

                <div class="p-6">

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                        Nom
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                        Prénom
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                        Email
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                        Rôle
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($users as $user)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $user->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $user->prenom }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $user->email }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                                {{ $user->role === 'admin' 
                                                    ? 'bg-blue-100 text-blue-800' 
                                                    : 'bg-gray-100 text-gray-700' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                                         
                                            {{-- Edit --}}
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class=" rede px-3 py-1 text-sm bg-yellow-400 hover:bg-yellow-500 text-white rounded-md shadow transition">
                                                ✏️ Modifier
                                            </a>
                                           <br> <br>
                                            {{-- Delete --}}
                                            <form method="POST"
                                                action="{{ route('admin.users.destroy', $user->id) }}"
                                                class="inline-block"
                                                onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="red px-3 py-1 text-sm bg-red-500 hover:bg-red-600 text-white rounded-md shadow transition"> 
                                                    🗑 Supprimer
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <style>
                                .red {
                                   color: #0b0a0a;
                                }
                                .red:hover {
                                    background-color: #dc2626;
                                }
                                .rede {
                                   color: #0b0a0a;
                                }
                                .rede:hover {
                                    background-color: #069590;
                                }

                            </style>

                        </table>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-admin-app-layout>