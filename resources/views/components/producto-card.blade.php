<div>
    <h3> {{ $producto->nombre }} </h3>
    <h4> {{ $producto->categoria->label() }} </h4>
    <strong> {{ $producto->precio }} </strong>
    <p> {{ $producto->descripcion }} </p>
</div>