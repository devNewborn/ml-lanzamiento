<x-layout.app>
    <x-slot:title>
        Productos de la categoría {{ $categoria }}
        </x-slot>
        <div>
            @forelse($products as $product)
            <x-producto-card :producto="$product" />
            @empty
            <p>No hay productos registrados</p>
            @endforelse
        </div>
</x-layout.app>