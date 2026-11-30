<?php
session_start();
require_once "../includes/conexion.php";

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

// Estadísticas
$productos = $conn->query("SELECT COUNT(*) AS total FROM productos WHERE estado = 'activo'")->fetch_assoc()['total'];
$clientes = $conn->query("SELECT COUNT(*) AS total FROM clientes")->fetch_assoc()['total'];
$pedidos = $conn->query("SELECT COUNT(*) AS total FROM pedidos")->fetch_assoc()['total'];
$pendientes = $conn->query("SELECT COUNT(*) AS total FROM pedidos WHERE estado = 'pendiente'")->fetch_assoc()['total'];
$ventas = $conn->query("SELECT COALESCE(SUM(total),0) AS total FROM pedidos")->fetch_assoc()['total'];

// Últimos pedidos
$sql = "SELECT p.id, p.fecha_pedido, p.total, p.estado,
               c.nombre, c.apellido
        FROM pedidos p
        LEFT JOIN clientes c ON p.cliente_id = c.id
        ORDER BY p.id DESC LIMIT 5";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Admin | DAYANNA</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #111;
    color: white;
}

header {
    background: #000;
    padding: 25px;
    border-bottom: 2px solid #d4af37;
    text-align: center;
}

header h1 {
    color: #d4af37;
    margin: 0;
    letter-spacing: 3px;
}

header p {
    color: #ccc;
}

.contenedor {
    width: 95%;
    max-width: 1300px;
    margin: auto;
    padding: 30px 0;
}

.bienvenida {
    margin-bottom: 30px;
}

.bienvenida h2 {
    color: #d4af37;
}

.estadisticas {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.tarjeta {
    background: #1c1c1c;
    border: 1px solid #d4af37;
    border-radius: 12px;
    padding: 25px;
    transition: 0.3s;
}

.tarjeta:hover {
    transform: translateY(-5px);
    background: #252525;
}

.tarjeta h3 {
    color: #d4af37;
    margin-top: 0;
}

.tarjeta p {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 0;
}

.menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.boton {
    display: block;
    background: #1c1c1c;
    border: 1px solid #d4af37;
    padding: 25px;
    border-radius: 12px;
    text-decoration: none;
    color: white;
    transition: 0.3s;
}

.boton:hover {
    background: #d4af37;
    color: black;
    transform: translateY(-4px);
}

.boton h3 {
    margin-top: 0;
}

.boton p {
    color: #bbb;
}

.boton:hover p {
    color: #222;
}

.tabla-contenedor {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #1c1c1c;
}

th {
    background: #d4af37;
    color: black;
    padding: 14px;
}

td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #444;
}

footer {
    text-align: center;
    padding: 25px;
    color: #aaa;
    border-top: 1px solid #333;
}

.cerrar {
    display: inline-block;
    margin-top: 20px;
    background: #8b0000;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

.cerrar:hover {
    background: #b00000;
}

</style>
</head>

<body>

<header>
    <h1>DAYANNA</h1>
    <p>Panel de administración | El lujo que deja huella.</p>
</header>

<div class="contenedor">

<div class="bienvenida">
    <h2>Bienvenido, <?= htmlspecialchars($_SESSION['admin_usuario']) ?> 💎</h2>
    <p>Administra tu joyería desde un solo lugar.</p>
</div>

<div class="estadisticas">

<div class="tarjeta">
    <h3>Productos activos</h3>
    <p><?= (int)$productos ?></p>
</div>

<div class="tarjeta">
    <h3>Clientes</h3>
    <p><?= (int)$clientes ?></p>
</div>

<div class="tarjeta">
    <h3>Pedidos</h3>
    <p><?= (int)$pedidos ?></p>
</div>

<div class="tarjeta">
    <h3>Pedidos pendientes</h3>
    <p><?= (int)$pendientes ?></p>
</div>

<div class="tarjeta">
    <h3>Ingresos acumulados</h3>
    <p><?= number_format((float)$ventas, 2) ?> Bs</p>
</div>

</div>

<h2 style="color:#d4af37;">Administración</h2>

<div class="menu">

<a href="admin_productos.php" class="boton">
    <h3>💍 Productos</h3>
    <p>Agregar, editar y administrar productos.</p>
</a>

<a href="admin_pedidos.php" class="boton">
    <h3>📦 Pedidos</h3>
    <p>Consultar y gestionar pedidos de clientes.</p>
</a>

<a href="admin_clientes.php" class="boton">
    <h3>👥 Clientes</h3>
    <p>Consultar los clientes registrados.</p>
</a>

<a href="admin_ventas.php" class="boton">
    <h3>💰 Ventas</h3>
    <p>Consultar ingresos e historial de ventas.</p>
</a>

<a href="admin_reservas.php" class="boton">
    💎 Gestionar reservas
    <small> consulta, confirmar y administrar las reservas de joyas realizadas por los clientes.</small>
</a>

<a href="catalogo.php" class="boton">
    <h3>🛍️ Catálogo</h3>
    <p>Ver la tienda como un cliente.</p>
</a>

</div>

<h2 style="color:#d4af37;">Últimos pedidos</h2>

<div class="tabla-contenedor">

<table>

<thead>
<tr>
    <th>N°</th>
    <th>Cliente</th>
    <th>Fecha</th>
    <th>Total</th>
    <th>Estado</th>
</tr>
</thead>

<tbody>

<?php if ($resultado && $resultado->num_rows > 0): ?>

<?php while ($pedido = $resultado->fetch_assoc()): ?>

<tr>
    <td><?= (int)$pedido['id'] ?></td>
    <td><?= htmlspecialchars(($pedido['nombre'] ?? '') . ' ' . ($pedido['apellido'] ?? '')) ?></td>
    <td><?= htmlspecialchars($pedido['fecha_pedido'] ?? '') ?></td>
    <td><?= number_format((float)$pedido['total'], 2) ?> Bs</td>
    <td><?= htmlspecialchars($pedido['estado'] ?? '') ?></td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="5">No hay pedidos registrados.</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>

<a href="logout_admin.php" class="cerrar">Cerrar sesión</a>

</div>

<footer>
    Joyería DAYANNA | El lujo que deja huella.
</footer>

</body>
</html>