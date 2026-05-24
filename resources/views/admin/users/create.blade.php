<x-admin-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ajouter utilisateur') }}

        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="mb-4">
                        <input type="text" name="prenom" placeholder="Prénom" class="border p-2 w-full mb-2">

                        <input type="text" name="name" placeholder="Nom" class="border p-2 w-full mb-2">

                        <input type="email" name="email" placeholder="Email" class="border p-2 w-full mb-2">

                        <input type="password" name="password" placeholder="Mot de passe" class="border p-2 w-full mb-2">

                        <select name="role" class="border p-2 w-full mb-4">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>

                        <button type="submit"
                            class="bg-blue-600 text-blck px-4 py-2 rounded hover:bg-blue-700">
                            Ajouter
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
</x-admin-app-layout>