<?php
session_start();
require_once "../includes/conexion.php";

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

$sql = "SELECT c.id, c.nombre, c.apellido, c.ci, c.telefono, c.direccion,
               u.correo
        FROM clientes c
        LEFT JOIN usuarios u ON c.usuario_id = u.id
        ORDER BY c.id DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Clientes | DAYANNA</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #111;
    color: white;
}

header {
    background: #000;
    padding: 25px;
    text-align: center;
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
    color: #000;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
    font-weight: bold;
    margin-bottom: 20px;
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

.tabla-contenedor {
    overflow-x: auto;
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
    <p>Administración de clientes</p>
</header>

<div class="contenedor">

<a href="panel_admin.php" class="volver">← Volver al panel</a>

<h2>Clientes registrados</h2>

<div class="tabla-contenedor">

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Apellido</th>
    <th>CI</th>
    <th>Teléfono</th>
    <th>Dirección</th>
    <th>Correo</th>
</tr>
</thead>

<tbody>

<?php if ($resultado && $resultado->num_rows > 0): ?>

<?php while ($cliente = $resultado->fetch_assoc()): ?>

<tr>
    <td><?= htmlspecialchars((string)$cliente['id']) ?></td>
    <td><?= htmlspecialchars($cliente['nombre'] ?? '') ?></td>
    <td><?= htmlspecialchars($cliente['apellido'] ?? '') ?></td>
    <td><?= htmlspecialchars($cliente['ci'] ?? '') ?></td>
    <td><?= htmlspecialchars($cliente['telefono'] ?? '') ?></td>
    <td><?= htmlspecialchars($cliente['direccion'] ?? '') ?></td>
    <td><?= htmlspecialchars($cliente['correo'] ?? '') ?></td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="7">No hay clientes registrados.</td>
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