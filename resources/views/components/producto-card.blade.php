<div>
    <h3> {{ $producto->nombre }} </h3>
    <h4> {{ $producto->categoria->nombre }} </h4>
    <strong> {{ $producto->precio }} </strong>
    <p> {{ $producto->descripcion }} </p>
    <div>
        @forelse($producto->etiquetas as $etiqueta)
        <span>{{ $etiqueta->nombre }}</span>
        @empty
        <p>Producto no etiquetado</p>
        @endforelse
    </div>
</div>