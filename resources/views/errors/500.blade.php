<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- EasyMDE --}}
    <link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">
    <script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>

    {{-- TinyMCE --}}
    <script src="https://cdn.tiny.cloud/1/hpvyxk6z0j9660ho971v45jg1x9l6zlre26ixpo12uxh2xkq/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="text-center">
            <h1 class="text-9xl font-bold">500</h1>
            <h2 class="text-2xl font-semibold mt-4">Error Interno del Servidor</h2>
            <p class="mt-2">Lo sentimos, ha ocurrido un error inesperado en nuestro servidor. Por favor, intente de
                nuevo más
                tarde.</p>
            <a href="{{ url('/') }}" class="btn btn-primary mt-4">Regresar al Inicio</a>
        </div>
    </div>
</body>

</html>
