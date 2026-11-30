<?php
session_start();

include("../includes/conexion.php");

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../pages/login_admin.php");
    exit;
}

$nombreAdmin = $_SESSION["admin_usuario"] ?? "Administrador";
$titulo = "Panel Administrador";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $titulo; ?> | Joyas Dayanna</title>

<style>
* {
    box-sizing: border-box;
}

body {
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
    margin: 0;
}

.contenedor {
    max-width: 1200px;
    margin: auto;
    padding: 25px;
}

.encabezado {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    border-bottom: 1px solid #b89635;
    padding-bottom: 20px;
}

.logo {
    color: #d4af37;
    font-size: 25px;
    font-weight: bold;
}

.usuario {
    color: #ccc;
}

.usuario strong {
    color: gold;
}

.botones a {
    display: inline-block;
    padding: 10px 15px;
    border-radius: 7px;
    text-decoration: none;
    margin: 4px;
    font-weight: bold;
}

.tienda {
    background: #d4af37;
    color: black;
}

.salir {
    background: #7d2525;
    color: white;
}

h1 {
    color: gold;
    text-align: center;
    margin-top: 35px;
}

.descripcion {
    text-align: center;
    color: #ccc;
    margin-bottom: 35px;
}

.informacion {
    background: #171717;
    border: 1px solid #403421;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 30px;
}

.informacion h2 {
    color: gold;
    margin-top: 0;
}

.menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.tarjeta {
    background: #171717;
    border: 1px solid #403421;
    border-radius: 15px;
    padding: 25px;
    text-align: center;
    transition: 0.3s;
}

.tarjeta:hover {
    border-color: gold;
    transform: translateY(-5px);
}

.icono {
    font-size: 38px;
}

.tarjeta h2 {
    color: gold;
}

.tarjeta p {
    color: #ccc;
    min-height: 40px;
}

.tarjeta a {
    display: inline-block;
    background: #d4af37;
    color: black;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 10px;
}

.tarjeta a:hover,
.botones a:hover {
    opacity: 0.8;
}

.pie {
    text-align: center;
    color: #888;
    margin-top: 40px;
    border-top: 1px solid #403421;
    padding-top: 20px;
}

@media(max-width: 600px) {
    .encabezado {
        justify-content: center;
        text-align: center;
    }
}
</style>
</head>

<body>

<div class="contenedor">

    <div class="encabezado">

        <div class="logo">
            JOYAS DAYANNA
        </div>

        <div class="usuario">
            Bienvenido:
            <strong>
                <?php echo htmlspecialchars($nombreAdmin); ?>
            </strong>
        </div>

        <div class="botones">

            <a href="../index.php" class="tienda">
                Ver tienda
            </a>

            <a href="cerrar_sesion.php" class="salir">
                Cerrar sesión
            </a>

        </div>

    </div>

    <h1>Panel de Administración</h1>

    <p class="descripcion">
        Gestiona tu joyería desde un solo lugar.
    </p>

    <div class="informacion">

        <h2>Administración de Joyas Dayanna</h2>

        <p>
            Desde este panel puedes controlar los productos,
            clientes, ventas, pedidos, reservas y pagos de tu tienda.
        </p>

    </div>

    <div class="menu">

        <!-- PRODUCTOS -->
        <div class="tarjeta">
            <div class="icono">💍</div>
            <h2>Productos</h2>
            <p>Agregar, editar y administrar las joyas.</p>
            <a href="productos.php">Ingresar</a>
        </div>

        <!-- CLIENTES -->
        <div class="tarjeta">
            <div class="icono">👥</div>
            <h2>Clientes</h2>
            <p>Consultar los clientes registrados.</p>
            <a href="clientes.php">Ingresar</a>
        </div>

        <!-- VENTAS -->
        <div class="tarjeta">
            <div class="icono">💰</div>
            <h2>Ventas</h2>
            <p>Consultar las ventas realizadas.</p>
            <a href="ventas.php">Ingresar</a>
        </div>

        <!-- PEDIDOS -->
        <div class="tarjeta">
            <div class="icono">📦</div>
            <h2>Pedidos</h2>
            <p>Administrar los pedidos de los clientes.</p>
            <a href="pedidos.php">Ingresar</a>
        </div>

        <!-- RESERVAS -->
        <div class="tarjeta">
            <div class="icono">📅</div>
            <h2>Reservas</h2>
            <p>Revisar y gestionar las reservas.</p>
            <a href="reservas.php">Ingresar</a>
        </div>

        <!-- PAGOS -->
        <div class="tarjeta">
            <div class="icono">💳</div>
            <h2>Revisión de pagos</h2>
            <p>Ver comprobantes y revisar los pagos.</p>
            <a href="pagos.php">Ingresar</a>
        </div>

        <!-- REPORTES -->
        <div class="tarjeta">
            <div class="icono">📊</div>
            <h2>Reportes</h2>
            <p>Consultar estadísticas, ventas, pagos y productos más vendidos.</p>
            <a href="reportes.php">Ingresar</a>
        </div>

    </div>

    <div class="pie">

        Joyas Dayanna | Diseño exclusivo en oro 18 Kltes

        <br><br>

        Sistema de administración

    </div>

</div>

</body>
</html>
