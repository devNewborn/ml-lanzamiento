<div>
    <h3> {{ $producto['nombre'] }} </h3>
    <h4> {{ $producto['categoria'] }} </h4>
    <strong> {{ $formatPrice($producto['precio']) }} </strong>
    <p> {{ $producto['descripcion'] }} </p>
</div>