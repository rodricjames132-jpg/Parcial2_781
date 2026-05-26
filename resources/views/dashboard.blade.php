<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-pink-600 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- PRODUCTOS --}}
                @can('ver productos')
                <a href="{{ route('products.index') }}"
                    class="bg-white hover:bg-pink-50 transition duration-300 rounded-2xl shadow-xl p-8 border border-pink-100 hover:scale-105">

                    <div class="text-center">

                        <div class="text-6xl mb-4">
                            📦
                        </div>

                        <h2 class="text-2xl font-bold text-gray-800">
                            Productos
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Gestionar productos
                        </p>

                    </div>

                </a>
                @endcan


                {{-- ROLES --}}
                @can('gestionar roles')
                <a href="{{ route('roles.index') }}"
                    class="bg-white hover:bg-blue-50 transition duration-300 rounded-2xl shadow-xl p-8 border border-blue-100 hover:scale-105">

                    <div class="text-center">

                        <div class="text-6xl mb-4">
                            🎭
                        </div>

                        <h2 class="text-2xl font-bold text-gray-800">
                            Roles
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Administrar roles
                        </p>

                    </div>

                </a>
                @endcan


                {{-- USUARIOS --}}
                @role('admin')
                <a href="{{ route('users.index') }}"
                    class="bg-white hover:bg-green-50 transition duration-300 rounded-2xl shadow-xl p-8 border border-green-100 hover:scale-105">

                    <div class="text-center">

                        <div class="text-6xl mb-4">
                            
                        </div>

                        <h2 class="text-2xl font-bold text-gray-800">
                        
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Gestionar usuarios
                        </p>

                    </div>

                </a>
                @endrole

            </div>

        </div>

    </div>
</x-app-layout>