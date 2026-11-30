<?php
session_start();
require_once "../includes/conexion.php";

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

// Totales
$sql_total = "SELECT COUNT(*) AS cantidad, COALESCE(SUM(total),0) AS ingresos FROM pedidos";
$res_total = $conn->query($sql_total);
$totales = $res_total->fetch_assoc();

// Pedidos
$sql = "SELECT p.id, p.fecha_pedido, p.total, p.estado,
               c.nombre, c.apellido, c.telefono
        FROM pedidos p
        LEFT JOIN clientes c ON p.cliente_id = c.id
        ORDER BY p.id DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ventas | DAYANNA</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #111;
    color: white;
}

header {
    background: #000;
    text-align: center;
    padding: 25px;
    border-bottom: 2px solid #d4af37;
}

header h1 {
    color: #d4af37;
    margin: 0;
}

header p {
    color: #ddd;
}

.contenedor {
    width: 95%;
    margin: 30px auto;
}

.volver {
    display: inline-block;
    background: #d4af37;
    color: black;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    margin-bottom: 20px;
}

.estadisticas {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin: 25px 0;
}

.tarjeta {
    background: #1c1c1c;
    border: 1px solid #d4af37;
    padding: 25px;
    border-radius: 10px;
    flex: 1;
    min-width: 200px;
}

.tarjeta h3 {
    color: #d4af37;
}

.tarjeta p {
    font-size: 28px;
    font-weight: bold;
}

.tabla-contenedor {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #1b1b1b;
}

th {
    background: #d4af37;
    color: black;
    padding: 14px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #444;
    text-align: center;
}

tr:hover {
    background: #292929;
}

footer {
    text-align: center;
    color: #aaa;
    padding: 25px;
}
</style>
</head>

<body>

<header>
    <h1>Joyería DAYANNA</h1>
    <p>Reporte de ventas</p>
</header>

<div class="contenedor">

<a href="panel_admin.php" class="volver">← Volver al panel</a>

<h2>Resumen de ventas</h2>

<div class="estadisticas">

<div class="tarjeta">
    <h3>Total de pedidos</h3>
    <p><?= (int)$totales['cantidad'] ?></p>
</div>

<div class="tarjeta">
    <h3>Ingresos acumulados</h3>
    <p><?= number_format((float)$totales['ingresos'], 2) ?> Bs</p>
</div>

</div>

<h2>Historial de pedidos</h2>

<div class="tabla-contenedor">
<table>

<thead>
<tr>
    <th>N° Pedido</th>
    <th>Cliente</th>
    <th>Teléfono</th>
    <th>Fecha</th>
    <th>Total</th>
    <th>Estado</th>
</tr>
</thead>

<tbody>

<?php if ($resultado && $resultado->num_rows > 0): ?>

<?php while ($venta = $resultado->fetch_assoc()): ?>

<tr>
    <td><?= (int)$venta['id'] ?></td>
    <td>
        <?= htmlspecialchars(($venta['nombre'] ?? '') . ' ' . ($venta['apellido'] ?? '')) ?>
    </td>
    <td><?= htmlspecialchars($venta['telefono'] ?? '') ?></td>
    <td><?= htmlspecialchars($venta['fecha_pedido'] ?? '') ?></td>
    <td><?= number_format((float)$venta['total'], 2) ?> Bs</td>
    <td><?= htmlspecialchars($venta['estado'] ?? '') ?></td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="6">Todavía no hay ventas registradas.</td>
</tr>

<?php endif; ?>

</tbody>
</table>
</div>

</div>

<footer>
    Joyería DAYANNA | El lujo que deja huella.
</footer>

</body>
</html>