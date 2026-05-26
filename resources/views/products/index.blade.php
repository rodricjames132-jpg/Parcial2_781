<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-3xl text-gray-800">
                📦 Productos
            </h2>

            @if(auth()->check() && auth()->user()->hasRole('admin'))
                <a href="{{ route('products.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl shadow transition">
                    + Nuevo Producto
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- TARJETAS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($products as $product)

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300">

                        {{-- HEADER CARD --}}
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-5 text-white">
                            <h2 class="text-2xl font-bold">
                                {{ $product->name }}
                            </h2>

                            <p class="text-sm opacity-80">
                                Producto #{{ $product->id }}
                            </p>
                        </div>

                        {{-- BODY --}}
                        <div class="p-5 space-y-3">

                            <div class="flex justify-between">
                                <span class="font-semibold text-gray-600">
                                    💲 Precio:
                                </span>

                                <span class="text-green-600 font-bold">
                                    Bs. {{ $product->price }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="font-semibold text-gray-600">
                                    📦 Stock:
                                </span>

                                <span class="font-bold text-gray-800">
                                    {{ $product->stock }}
                                </span>
                            </div>

                            {{-- BOTONES --}}
                            <div class="pt-4 flex flex-wrap gap-2">

                                {{-- VER --}}
                                <a href="{{ route('products.show', $product) }}"
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm transition">
                                    Ver
                                </a>

                                {{-- EDITAR --}}
                                @can('editar productos')
                                    <a href="{{ route('products.edit', $product) }}"
                                        class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm transition">
                                        Editar
                                    </a>
                                @endcan

                                {{-- ELIMINAR --}}
                                @can('eliminar productos')
                                    <form action="{{ route('products.destroy', $product) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition">
                                            Eliminar
                                        </button>
                                    </form>
                                @endcan

                                {{-- APROBAR --}}
                                @can('aprobar movimiento')
                                    <form action="{{ route('movements.approve', 2) }}"
                                        method="POST">

                                        @csrf

                                        <button type="submit"
                                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                            Aprobar
                                        </button>
                                    </form>
                                @endcan

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="col-span-3">
                        <div class="bg-white rounded-2xl shadow p-10 text-center">

                            <h2 class="text-2xl font-bold text-gray-700 mb-2">
                                😢 No hay productos
                            </h2>

                            <p class="text-gray-500">
                                Aún no se registraron productos.
                            </p>

                        </div>
                    </div>

                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>