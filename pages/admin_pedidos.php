<?php
session_start();
require_once "../includes/conexion.php";

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

if (!isset($_SESSION['csrf_pedidos'])) {
    $_SESSION['csrf_pedidos'] = bin2hex(random_bytes(32));
}

$mensaje = "";

$estados = [
    "pendiente",
    "confirmado",
    "preparando",
    "entregado",
    "cancelado"
];

// Cambiar estado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST['csrf']) ||
        !hash_equals($_SESSION['csrf_pedidos'], $_POST['csrf'])) {
        die("Solicitud no válida.");
    }

    $pedido_id = (int)($_POST['pedido_id'] ?? 0);
    $nuevo_estado = $_POST['estado'] ?? "";

    if ($pedido_id > 0 && in_array($nuevo_estado, $estados, true)) {

        $stmt = $conn->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $nuevo_estado, $pedido_id);

        if ($stmt->execute()) {
            $mensaje = "Estado del pedido actualizado correctamente.";
        } else {
            $mensaje = "No se pudo actualizar el pedido.";
        }

        $stmt->close();
    }
}

// Consultar pedidos
$sql = "SELECT p.id, p.fecha_pedido, p.total, p.estado,
               c.nombre, c.apellido, c.telefono, c.ci, c.direccion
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

<title>Pedidos | DAYANNA</title>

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
    text-align: center;
    border-bottom: 2px solid #d4af37;
}

header h1 {
    color: #d4af37;
    margin: 0;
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
    margin-bottom: 20px;
    font-weight: bold;
}

.mensaje {
    background: #1c1c1c;
    border: 1px solid #d4af37;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
}

.tabla-contenedor {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1000px;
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
    border-bottom: 1px solid #444;
    text-align: center;
}

select {
    padding: 8px;
    border-radius: 5px;
    background: #222;
    color: white;
    border: 1px solid #d4af37;
}

button {
    background: #d4af37;
    color: black;
    border: none;
    padding: 9px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #f1d36b;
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
    <p>Gestión de pedidos</p>
</header>

<div class="contenedor">

<a href="panel_admin.php" class="volver">← Volver al panel</a>

<h2>Pedidos de clientes</h2>

<?php if ($mensaje !== ""): ?>
<div class="mensaje">
    <?= htmlspecialchars($mensaje) ?>
</div>
<?php endif; ?>

<div class="tabla-contenedor">

<table>

<thead>
<tr>
    <th>N° Pedido</th>
    <th>Cliente</th>
    <th>CI</th>
    <th>Teléfono</th>
    <th>Dirección</th>
    <th>Fecha</th>
    <th>Total</th>
    <th>Estado</th>
    <th>Actualizar</th>
    <th>Detalle</th>


</tr>
</thead>

<tbody>

<?php if ($resultado && $resultado->num_rows > 0): ?>

<?php while ($pedido = $resultado->fetch_assoc()): ?>

<tr>

<td><?= (int)$pedido['id'] ?></td>

<td>
<?= htmlspecialchars(($pedido['nombre'] ?? '') . ' ' . ($pedido['apellido'] ?? '')) ?>
</td>

<td><?= htmlspecialchars($pedido['ci'] ?? '') ?></td>

<td><?= htmlspecialchars($pedido['telefono'] ?? '') ?></td>

<td><?= htmlspecialchars($pedido['direccion'] ?? '') ?></td>

<td><?= htmlspecialchars($pedido['fecha_pedido'] ?? '') ?></td>

<td><?= number_format((float)$pedido['total'], 2) ?> Bs</td>

<td><?= htmlspecialchars($pedido['estado'] ?? '') ?></td>

<td>

<form method="POST">

<input type="hidden" name="csrf"
value="<?= htmlspecialchars($_SESSION['csrf_pedidos']) ?>">

<input type="hidden" name="pedido_id"
value="<?= (int)$pedido['id'] ?>">

<select name="estado">

<?php foreach ($estados as $estado): ?>

<option value="<?= htmlspecialchars($estado) ?>"
<?= ($pedido['estado'] === $estado) ? 'selected' : '' ?>>

<?= ucfirst($estado) ?>

</option>

<?php endforeach; ?>

</select>

<button type="submit">Guardar</button>

</form>
<td>
    <a href="detalle_pedido_admin.php?id=<?= (int)$pedido['id'] ?>"
       style="display:inline-block;background:#d4af37;color:black;padding:9px 12px;text-decoration:none;border-radius:5px;font-weight:bold;">
       Ver detalle
    </a>
</td>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="9">No hay pedidos registrados.</td>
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