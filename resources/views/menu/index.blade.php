<x-layout.app>
    <x-slot:title>
        Menú
    </x-slot>
    <div>
        <div>
            <h2>Categorías</h2>
            <ul>
            @forelse($categories as $category)
                <li>
                    {{ $category->label }}: <span>{{ $category->productos_count }}</span>
                </li>
            @empty
            <li>No hay categorías registradas</li>
            @endforelse
            </ul>
        </div>
        @forelse($products as $product)
        <x-producto-card :producto="$product" />
        @empty
        <p>No hay productos registrados</p>
        @endforelse
    </div>
</x-layout.app>