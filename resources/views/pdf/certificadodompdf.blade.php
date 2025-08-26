<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Certificado Uso de Suelo</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            background-image: url("{{ public_path('images/fondo_certificado.jpg') }}");
            background-size: cover;
            background-repeat: no-repeat;
        }

        .contenido {
            padding: 80px;
            font-size: 12pt;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .tabla-firma {
            width: 100%;
            border-collapse: collapse;
            margin-top: 100px;
        }

        .tabla-firma td {
            border: 1px solid #000;
            padding: 8px;
        }
    </style>
</head>

<body>
    <div class="contenido">
        <h2>CERTIFICADO USO DE SUELO N°{{ $data['numero'] }}</h2>

        <p>
            Que el bien inmueble ubicado en la dirección <b>{{ $data['direccion'] }}</b>,
            donde funciona el establecimiento comercial <b>{{ $data['establecimiento'] }}</b>,
            según el Plan Básico de Ordenamiento Territorial del Municipio de Corozal – Sucre,
            está ubicado en la ZONA COMERCIAL 2 (ZC2).
        </p>

        <table class="tabla-firma">
            <tr>
                <td><b>Nombre</b></td>
                <td>{{ $data['funcionario'] }}</td>
            </tr>
            <tr>
                <td><b>Cargo</b></td>
                <td>{{ $data['cargo'] }}</td>
            </tr>
            <tr>
                <td><b>Firma</b></td>
                <td>____________________</td>
            </tr>
        </table>
    </div>
</body>

</html>
