<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-pink-600">
            Gestión de Roles
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-xl p-8 border border-pink-100">

                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-extrabold text-gray-800">
                        Lista de Roles
                    </h1>

                    <a href="{{ route('roles.create') }}"
                        class="bg-gradient-to-r from-pink-500 to-fuchsia-600 hover:scale-105 transition transform text-white font-bold px-5 py-3 rounded-xl shadow-lg">
                        + Crear Rol
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse overflow-hidden rounded-xl shadow">

                        <thead>
                            <tr class="bg-gradient-to-r from-pink-500 to-fuchsia-600 text-white">
                                <th class="p-4 text-left">ID</th>
                                <th class="p-4 text-left">Rol</th>
                                <th class="p-4 text-left">Permisos</th>
                                <th class="p-4 text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white">

                            @foreach($roles as $role)
                                <tr class="hover:bg-pink-50 transition">

                                    <td class="p-4 border-b">
                                        {{ $role->id }}
                                    </td>

                                    <td class="p-4 border-b font-semibold text-gray-700">
                                        {{ $role->name }}
                                    </td>

                                    <td class="p-4 border-b text-sm text-gray-600">
                                        {{ implode(', ', $role->permissions->pluck('name')->toArray()) }}
                                    </td>

                                    <td class="p-4 border-b text-center">

                                        <div class="flex justify-center gap-3">

                                            <a href="{{ route('roles.edit', $role) }}"
                                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl shadow-md transition duration-300">
                                                ✏️ Editar
                                            </a>

                                            @if($role->name !== 'admin')

                                                <form action="{{ route('roles.destroy', $role) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl shadow-md transition duration-300">
                                                         Eliminar
                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>