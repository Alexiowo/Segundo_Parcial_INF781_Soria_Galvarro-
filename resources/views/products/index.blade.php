<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Productos
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Lista de Productos
                </h1>

                {{-- BOTON CREAR --}}
                @if(auth()->check() && auth()->user()->hasRole('admin'))

                    <a href="{{ route('products.create') }}" style="
                                                                                    background:#2563eb;
                                                                                    color:white;
                                                                                    padding:10px 15px;
                                                                                    border-radius:6px;
                                                                                    display:inline-block;
                                                                                    margin-bottom:15px;
                                                                                    text-decoration:none;
                                                                                ">
                        Crear Producto
                    </a>

                @endif
                {{-- GESTIOANR ROLES --}}
                @can('gestionar roles')

                    <a href="{{ route('roles.index') }}" style="
                                            background:#9333ea;
                                            color:white;
                                            padding:10px 15px;
                                            border-radius:6px;
                                            display:inline-block;
                                            margin-bottom:15px;
                                        ">
                        Gestionar Roles
                    </a>

                @endcan
                </a>
                @if(session('success'))

                    <div style="
                                                            background:#16a34a;
                                                            color:white;
                                                            padding:10px;
                                                            border-radius:6px;
                                                            margin-bottom:15px;
                                                        ">
                        {{ session('success') }}
                    </div>

                @endif

                <table class="table-auto w-full mt-5 border border-gray-300">

                    <thead>

                        <tr style="background:#e5e7eb;">

                            <th class="border p-3">
                                ID
                            </th>

                            <th class="border p-3">
                                Nombre
                            </th>

                            <th class="border p-3">
                                Precio
                            </th>

                            <th class="border p-3">
                                Stock
                            </th>

                            <th class="border p-3">
                                Acciones
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>

                                <td class="border p-3">
                                    {{ $product->id }}
                                </td>

                                <td class="border p-3">
                                    {{ $product->name }}
                                </td>

                                <td class="border p-3">
                                    {{ $product->price }}
                                </td>

                                <td class="border p-3">
                                    {{ $product->stock }}
                                </td>

                                <td class="border p-3">

                                    {{-- VER --}}
                                    <a href="{{ route('products.show', $product) }}" style="
                                                                                                    background:#16a34a;
                                                                                                    color:white;
                                                                                                    padding:6px 10px;
                                                                                                    border-radius:6px;
                                                                                                    text-decoration:none;
                                                                                                    margin-right:5px;
                                                                                                ">
                                        Ver
                                    </a>

                                    @can('editar productos')

                                                                    <a href="{{ route('products.edit', $product) }}" style="
                                            background:#eab308;
                                            color:white;
                                            padding:6px 10px;
                                            border-radius:6px;
                                            text-decoration:none;
                                        ">
                                                                        Editar
                                                                    </a>

                                    @endcan
                                    {{-- Registrar Movimiento --}}
                                    @can('registrar movimiento')

                                        <form action="{{ route('products.registerMovement', $product) }}" method="POST"
                                            style="display:inline;">

                                            @csrf

                                            <button type="submit" style="
                                                                                                background:#0ea5e9;
                                                                                                color:white;
                                                                                                padding:6px 10px;
                                                                                                border:none;
                                                                                                border-radius:6px;
                                                                                            ">
                                                Registrar Movimiento
                                            </button>

                                        </form>

                                    @endcan
                                    {{-- Aprobar Movimiento --}}
                                    @if(auth()->user()->hasRole('admin') || auth()->user()->can('aprobar movimiento'))

                                        <form action="{{ route('products.approve', $product) }}" method="POST"
                                            style="display:inline;">

                                            @csrf

                                            <button type="submit" style="
                                                                                                                                background:#9333ea;
                                                                                                                                color:white;
                                                                                                                                padding:6px 10px;
                                                                                                                                border:none;
                                                                                                                                border-radius:6px;
                                                                                                                            ">
                                                Aprobar Movimiento
                                            </button>

                                        </form>

                                    @endif



                                    {{-- ELIMINAR --}}
                                    @can('eliminar productos')

                                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                                            style="display:inline;">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                style="
                                                                                                                                                                    background:#dc2626;
                                                                                                                                                                    color:white;
                                                                                                                                                                    padding:6px 10px;
                                                                                                                                                                    border:none;
                                                                                                                                                                    border-radius:6px;
                                                                                                                                                                    cursor:pointer;
                                                                                                                                                                ">
                                                Eliminar
                                            </button>

                                        </form>

                                    @endcan

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center p-4">

                                    No hay productos

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>