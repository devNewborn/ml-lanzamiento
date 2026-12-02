<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lanzamiento</title>
</head>

<body>
    <div>
        <h1>Producto: {{config('lanzamiento.nombre')}} </h1>
        <h2>Lanzamiento: {{ $releaseDate }} </h2>
    </div>
    <div>
        <h3>{{ $message }}</h3>
    </div>
</body>

</html>