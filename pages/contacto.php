<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$numeroWhatsApp = "59172347360";

$mensaje = "Hola, Joyas Dayanna. Quisiera información sobre sus joyas.";

$whatsapp = "https://wa.me/" . $numeroWhatsApp . "?text=" . urlencode($mensaje);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contacto | Joyas Dayanna</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #0b0b0b;
            color: white;
            font-family: Arial, sans-serif;
        }

        .contacto {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            text-align: center;
        }

        .contenido {
            max-width: 650px;
            width: 100%;
            padding: 45px 25px;
            background: #171717;
            border: 1px solid #d4af37;
            border-radius: 15px;
        }

        h1 {
            color: #d4af37;
            font-size: 38px;
        }

        h2 {
            color: #d4af37;
        }

        p {
            color: #ccc;
            line-height: 1.8;
        }

        .lema {
            color: #d4af37;
            font-weight: bold;
        }

        .whatsapp {
            display: inline-block;
            background: #25D366;
            color: white;
            text-decoration: none;
            padding: 16px 25px;
            border-radius: 8px;
            font-weight: bold;
            margin: 25px 0;
        }

        .whatsapp:hover {
            background: #1da851;
        }

        .numero {
            color: #d4af37;
            font-size: 21px;
        }

        .volver {
            display: block;
            color: #d4af37;
            margin-top: 20px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<section class="contacto">

    <div class="contenido">

        <h1>Joyas Dayanna</h1>

        <p class="lema">
            Diseño exclusivo en oro 18 Kltes
        </p>

        <h2>Contáctanos</h2>

        <p>
            Estamos para ayudarte. Escríbenos directamente
            por WhatsApp para consultar nuestros productos,
            precios, disponibilidad y reservas.
        </p>

       <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg"
     width="24"
     style="vertical-align: middle; margin-right: 8px;">
CONTACTAR POR WHATSAPP

        <p class="numero">+591 72347360</p>

        <p>Será un gusto atenderte.</p>

        <a class="volver" href="../index.php">
            Volver al inicio
        </a>

    </div>

</section>

</body>
</html>