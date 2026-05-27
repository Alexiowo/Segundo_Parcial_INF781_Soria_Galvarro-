<x-app-layout>

    <div class="py-6">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Detalle del Rol
                </h1>

                <p>
                    <strong>ID:</strong>
                    {{ $role->id }}
                </p>

                <p class="mt-3">
                    <strong>Nombre:</strong>
                    {{ $role->name }}
                </p>

                <h2 class="text-xl font-bold mt-5 mb-3">
                    Permisos
                </h2>

                <ul>

                    @forelse($role->permissions as $permission)

                        <li
                            style="
                                background:#e5e7eb;
                                padding:8px;
                                margin-bottom:5px;
                                border-radius:5px;
                            "
                        >
                            {{ $permission->name }}
                        </li>

                    @empty

                        <li>
                            No tiene permisos
                        </li>

                    @endforelse

                </ul>

                <a
                    href="{{ route('roles.index') }}"
                    style="
                        background:#2563eb;
                        color:white;
                        padding:10px 15px;
                        border-radius:6px;
                        display:inline-block;
                        margin-top:20px;
                        text-decoration:none;
                    "
                >
                    Volver
                </a>

            </div>

        </div>

    </div>

</x-app-layout>