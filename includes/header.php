<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($titulo)) {
    $titulo = "Joyas Dayanna";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($titulo); ?> | Joyas Dayanna</title>

    <link rel="stylesheet" href="/joyeria%20dayanna/assets/css/style.css">

    <style>
        .header {
            background: #0b0b0b !important;
            color: white !important;
            padding: 20px;
            border-bottom: 1px solid gold;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header .logo {
            color: gold !important;
            text-decoration: none;
            font-size: 25px;
            font-weight: bold;
        }

        .header .logo span {
            color: white;
        }

        .header .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .header .nav a,
        .header-actions a {
            color: gold !important;
            text-decoration: none;
            font-size: 16px;
        }

        .header .nav a:hover,
        .header-actions a:hover {
            color: white !important;
        }

        .header-actions {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        @media(max-width: 650px) {
            .header {
                flex-direction: column;
                text-align: center;
            }

            .header .nav {
                justify-content: center;
            }

            .header-actions {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<header class="header">

    <a href="/joyeria%20dayanna/index.php" class="logo">
        JOYAS <span>DAYANNA</span>
    </a>

    <nav class="nav">
        <a href="/joyeria%20dayanna/index.php">Inicio</a>
        <a href="/joyeria%20dayanna/pages/catalogo.php">Colección</a>
        <a href="/joyeria%20dayanna/pages/nosotros.php">Nosotros</a>
        <a href="/joyeria%20dayanna/pages/contacto.php">Contacto</a>
    </nav>

    <div class="header-actions">

        <a href="/joyeria%20dayanna/pages/favoritos.php">
            ♡ Favoritos
        </a>

        <a href="/joyeria%20dayanna/pages/carrito.php">
            🛒 Carrito
        </a>

        <?php if (isset($_SESSION["cliente_id"])) { ?>

            <a href="/joyeria%20dayanna/pages/mi_cuenta.php">
                Hola, <?php echo htmlspecialchars($_SESSION["nombre_cliente"]); ?> 👋
            </a>

        <?php } else { ?>

            <a href="/joyeria%20dayanna/pages/login_cliente.php">
                Mi cuenta
            </a>

        <?php } ?>

<a href="/joyeria%20dayanna/pages/politicas_privacidad.php">
    Políticas de Privacidad
</a>

<a href="/joyeria%20dayanna/pages/terminos_condiciones.php">
    Términos y Condiciones
</a>

<a href="/joyeria%20dayanna/pages/login_admin.php">
            ⚙ Administración
            </a>
            
    </div>

</header>