<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        {{ $title ?? config('name') }}
    </title>
</head>

<body>
    <x-layout.header />
    {{ $slot}}
    <x-layout.footer />
</body>

</html>