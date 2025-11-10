<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo mensaje de contacto</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #1ec1b1;
            background-color: #fff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #1ec1b1;
            border-radius: 5px;
            padding: 20px;
        }

        .asunto {
            background-color: #f0f0f0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 16px;
        }

        h1 {
            color: #1ec1b1;
            text-align: center;
            margin-bottom: 10px;
        }

        .asunto h3 {
            font-weight: bold;
        }

        .msg {
            background-color: #f0f0f0;
            padding: 10px;
            border-radius: 3px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Nuevo mensaje de contacto</h1>
        <div>
            <header class="asunto">
                <h3>Correo de contacto mandado por {{ $correo }}</h3>
                <p>Nombre: <span>{{ $nombre }}</span></p>
            </header>

            <p class="msg">{{ $mensaje }}</p>
        </div>
    </div>
</body>

</html>
