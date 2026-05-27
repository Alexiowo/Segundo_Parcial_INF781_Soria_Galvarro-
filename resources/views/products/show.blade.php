<x-app-layout>

    <div class="py-6">

        <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

            <h1 class="text-2xl font-bold mb-4">
                Ver Producto
            </h1>

            <p><strong>ID:</strong> {{ $product->id }}</p>

            <p><strong>Nombre:</strong> {{ $product->name }}</p>

            <p><strong>Descripción:</strong> {{ $product->description }}</p>

            <p><strong>Precio:</strong> {{ $product->price }}</p>

            <p><strong>Stock:</strong> {{ $product->stock }}</p>

        </div>

    </div>

</x-app-layout>