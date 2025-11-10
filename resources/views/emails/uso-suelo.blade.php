<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
</head>

<body>
    <h2>{{ $title }}</h2>
    <p>{{ $body }}</p>

    <p>
        <a href="{{ $url }}"
            style="display:inline-block;padding:10px 20px;
                  background-color:#2563eb;color:#fff;
                  text-decoration:none;border-radius:5px;">
            Ver más
        </a>
    </p>

    <p>Este correo fue generado automáticamente desde {{ config('app.name') }}.</p>
</body>

</html>
