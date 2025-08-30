<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Certificado Uso de Suelo</title>
    <style>
        @page {
            margin: 0cm 0cm;
        }

        body {
            margin-top: 1cm;
            margin-right: 1cm;
            margin-bottom: 1cm;
            margin-left: 1cm;
            padding: 0px;
            font-family: DejaVu Sans, sans-serif;
            font-size: 8pt;
            line-height: 1;
        }

        .contenido {
            /* padding: 80px; */
            font-size: 10pt;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .tabla-firma {
            width: 100%;
            border-collapse: collapse;
            margin-top: 100px;
            line-height: 1;
            font-size: 8pt;
        }

        .tabla-firma td {
            border: 1px solid #000;
            padding: 0px;
        }

        .tabla-encabezado {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            text-align: center;
            line-height: 0.5;
            /* interlineado sencillo */
        }

        .tabla-encabezado td {
            text-align: center;
            vertical-align: middle;
            padding: 2px 5px;
            line-height: 0.5;
            /* interlineado sencillo */
        }

        .tabla-borde,
        .td-borde {
            border: 1px solid black;
            border-collapse: collapse;
        }

        .centrado {
            text-align: center;
        }

        .cuerpo {
            font-size: 12pt;
        }

        .firmaprincipal {
            font-size: 12pt;
        }
    </style>
</head>

<body>
    <div class="contenido">
        <table class="tabla-encabezado tabla-borde">
            <tr class="tr-borde">
                <td class="td-borde" style="width: 20%;">
                    <img src="{{ public_path('img/escudocolombia.png') }}" alt="Escudo Colombia" width="80">
                </td>
                <td class="td-borde" colspan="2" style="width: 60%; font-weight: bold; line-height: 1.4;">
                    <p>
                        REPUBLICA DE COLOMBIA<br>
                        MUNICIPIO DE COROZAL – SUCRE<br>
                        ALCALDIA MUNICIPAL<br>
                        NIT: 892.280.032-2<br>
                        SECRETARIA DE PLANEACION<br>
                        <span style="text-decoration: underline;">CERTIFICADO</span>
                    </p>
                </td>
                <td style="width: 20%;">
                    <img src="{{ public_path('img/escudocorozalsucre.png') }}" alt="Escudo Corozal" width="80">
                </td>
            </tr>
            <tr class="tr-borde">
                <td class="td-borde">Código: F-PE-E-07</td>
                <td class="td-borde">Versión: 01</td>
                <td class="td-borde">Fecha: Noviembre 01 de 2011</td>
                <td class="td-borde">Página 1 de 1</td>
            </tr>
        </table>
    </div>

    <table class="tabla-encabezado">
        <tr>
            <td>
                <h2>CERTIFICADO USO DE SUELO</h2>
            </td>
            <td><img src="{{ public_path("storage/qrcodes/qr_{$data['numero']}.png") }}" alt="QR Certificado"
                    width="100"></td>
        </tr>
    </table>
    <div class="cuerpo">
        <p class="centrado">
            <b>LA SUSCRITA SECRETARIA DE PLANEACION MUNICIPAL <br><br>CERTIFICA:</b>
        </p>

        <p>
            Que el bien inmueble ubicado en la dirección <b>{{ $data['direccion'] }}</b>, donde funciona el
            establecimiento
            comercial <b>{{ $data['establecimiento'] }}</b>, según el Plan Básico de Ordenamiento Territorial del
            Municipio
            de Corozal – Sucre, está ubicado en la <b>{{ $data['area'] }}</b> (Artículo 73). <br><br>

            Que los usos de suelo de la <b>{{ $data['area'] }}</b> es la siguiente:<br>
        <ul>
            <li><b>Uso principal:</b> {{ $data['usoprincipal'] }}.</li>
            <li><b>Uso complementario:</b> {{ $data['usocomplementario'] }}.</li>
            <li><b>Uso restringido:</b> {{ $data['usorestringido'] }}.</li>
            <li><b>Uso prohibido:</b> {{ $data['usoprohibido'] }}.</li>
        </ul>

        <br>

        Es de anotar que el Plan Básico de Ordenamiento Territorial – PBOT, se encuentra en fase de reajuste y
        modernización, por lo que los usos de suelo en el Municipio de Corozal podrían estar sujeto algunos cambios.

        La presente certificación se expide a solicitud del señor(a) {{ $data['nombresolicitante'] }}
        {{ $data['identificacionsolicitante'] }} se
        firma a los {{ $data['fechafirma'] }}.
        </p>
    </div>
    <br>
    <table style="width:100%; border-collapse:collapse; margin:0; padding:0;">
        <tr>
            <!-- Columna firma (ocupa 4 columnas) -->
            <td colspan="4" style="text-align:center; vertical-align:middle; margin:0; padding:0;">
                <p class="centrado firmaprincipal" style="text-transform: uppercase; margin:0; padding:0;">
                    <img src="{{ public_path('storage/' . $data['firmasecretario']) }}" alt="Firma Secretario"
                        width="100px" height="50px"><br>
                    <b>{{ $data['secretario'] }}<br>{{ $data['cargosecretario'] }}</b>
                </p>
            </td>

            <!-- Columna QR -->
            <td style="text-align:center; vertical-align:middle; margin:0; padding:0;">
                <img src="{{ public_path("storage/qrcodes/qr_{$data['numero']}.png") }}" alt="QR Certificado"
                    style="width:76px; height:76px;">
            </td>
        </tr>
    </table>

    <table class="tabla-firma"
        style="border-collapse: collapse; width:100%; font-size:10px; line-height:1; margin:5px 0 0 0; padding:0;">
        <tr>
            <td style="padding:2px;"></td>
            <td class="centrado" style="padding:2px;"><b>NOMBRE CARGO</b></td>
            <td class="centrado" style="padding:2px;"><b>FIRMA</b></td>
            <td class="centrado" style="padding:2px;"><b>FECHA</b></td>
        </tr>
        <tr>
            <td style="padding:2px;">Proyectó</td>
            <td style="padding:2px;">{{ $data['elabora'] . ' - ' . $data['cargoelabora'] }}</td>
            <td class="centrado" style="padding:2px;">
                <img src="{{ public_path('storage/' . $data['firmaelabora']) }}" alt="Firma Proyectó" width="100px"
                    height="20px">
            </td>
            <td style="padding:2px;">{{ $data['fechafinal'] }}</td>
        </tr>
        <tr>
            <td style="padding:2px;">Revisó</td>
            <td style="padding:2px;">{{ $data['aprueba'] . ' - ' . $data['cargoaprueba'] }}</td>
            <td class="centrado" style="padding:2px;">
                <img src="{{ public_path('storage/' . $data['firmaaprueba']) }}" alt="Firma Revisó" width="100px"
                    height="20px">
            </td>
            <td style="padding:2px;">{{ $data['fechafinal'] }}</td>
        </tr>
        <tr>
            <td colspan="4" style="padding:2px; text-align:justify;">
                Los arriba firmantes declaramos que hemos revisado el documento y lo encontramos ajustado
                a las normas y disposiciones legales vigentes y por lo tanto, bajo nuestra responsabilidad lo
                presentamos para la firma
            </td>
        </tr>
    </table>
</body>

</html>
