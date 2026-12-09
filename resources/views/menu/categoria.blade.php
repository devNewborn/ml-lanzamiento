<x-layout.app>
    <x-slot:title>
        Productos de la categoría {{ $categoria->label() }}
        </x-slot>
        <div>
            @forelse($products as $product)
            <x-producto-card :producto="$product" />
            @empty
            <p>No hay productos en esta categoria</p>
            @endforelse
        </div>
</x-layout.app>