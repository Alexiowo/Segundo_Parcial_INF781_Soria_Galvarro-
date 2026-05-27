<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Rol
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Editar Rol
                </h1>

                <form
                    action="{{ route('roles.update', $role) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    {{-- NOMBRE --}}
                    <label>
                        Nombre del Rol
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ $role->name }}"
                        required
                        style="
                            width:100%;
                            border:1px solid #ccc;
                            padding:10px;
                            margin-top:5px;
                            margin-bottom:20px;
                            border-radius:6px;
                        "
                    >

                    {{-- PERMISOS --}}
                    <h3 class="font-bold mb-2">
                        Permisos
                    </h3>

                    @foreach($permissions as $permission)

                        <div style="margin-bottom:10px;">

                            <input
                                type="checkbox"
                                name="permissions[]"
                                value="{{ $permission->name }}"

                                {{ $role->permissions->contains('id', $permission->id)
    ? 'checked'
    : '' }}
                            >

                            {{ $permission->name }}

                        </div>

                    @endforeach

                    {{-- BOTON --}}
                    <button
                        type="submit"
                        style="
                            background:#16a34a;
                            color:white;
                            padding:10px 15px;
                            border:none;
                            border-radius:6px;
                        "
                    >
                        Actualizar
                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>