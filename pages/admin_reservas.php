<?php
session_start();
require_once "../includes/conexion.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

if (isset($_POST['actualizar'])) {
    $id = intval($_POST['id']);
    $estado = $_POST['estado'];
    $observaciones = $_POST['observaciones'];

    $stmt = $conn->prepare("UPDATE reservas SET estado=?, observaciones=? WHERE id=?");
    $stmt->bind_param("ssi", $estado, $observaciones, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_reservas.php");
    exit;
}

$sql = "SELECT r.*, 
        c.nombre AS nombre_cliente,
        c.apellido AS apellido_cliente,
        p.nombre AS nombre_producto
        FROM reservas r
        LEFT JOIN clientes c ON r.cliente_id = c.id
        LEFT JOIN productos p ON r.producto_id = p.id
        ORDER BY r.id DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas - joyas Dayanna</title>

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
}

.contenedor {
    width: 95%;
    max-width: 1200px;
    margin: 30px auto;
}

h2 {
    color: #d4af37;
}

.tabla {
    width: 100%;
    border-collapse: collapse;
    background: #1c1c1c;
}

.tabla th {
    background: #d4af37;
    color: black;
    padding: 12px;
}

.tabla td {
    padding: 12px;
    border-bottom: 1px solid #444;
    text-align: center;
}

select, textarea, button {
    padding: 9px;
    border-radius: 5px;
}

textarea {
    width: 130px;
}

button {
    background: #d4af37;
    border: none;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #f0cf62;
}

.volver {
    display: inline-block;
    padding: 12px 18px;
    background: #d4af37;
    color: black;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    margin-bottom: 20px;
}
</style>
</head>

<body>

<header>
    <h1>💎 Joyas Dayanna</h1>
    <p>Administración de reservas</p>
</header>

<div class="contenedor">

<a href="panel_admin.php" class="volver">← Volver al panel</a>

<h2>Reservas de clientes</h2>

<table class="tabla">
<thead>
<tr>
    <th>ID</th>
    <th>Cliente</th>
    <th>Producto</th>
    <th>Fecha</th>
    <th>Cantidad</th>
    <th>Estado</th>
    <th>Observaciones</th>
    <th>Actualizar</th>
</tr>
</thead>

<tbody>

<?php if ($resultado && $resultado->num_rows > 0): ?>

<?php while ($reserva = $resultado->fetch_assoc()): ?>

<tr>
    <td><?= $reserva['id'] ?></td>

    <td>
        <?= htmlspecialchars(($reserva['nombre_cliente'] ?? '') . ' ' . ($reserva['apellido_cliente'] ?? '')) ?>
    </td>

    <td>
        <?= htmlspecialchars($reserva['nombre_producto'] ?? 'Producto no encontrado') ?>
    </td>

    <td>
        <?= htmlspecialchars($reserva['fecha_reserva'] ?? '') ?>
    </td>

    <td>
        <?= htmlspecialchars($reserva['cantidad'] ?? '') ?>
    </td>

    <td>
        <?= htmlspecialchars($reserva['estado'] ?? '') ?>
    </td>

    <td>
        <?= htmlspecialchars($reserva['observaciones'] ?? '') ?>
    </td>

    <td>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $reserva['id'] ?>">

            <select name="estado">
                <option value="pendiente" <?= ($reserva['estado'] == 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
                <option value="confirmada" <?= ($reserva['estado'] == 'confirmada') ? 'selected' : '' ?>>Confirmada</option>
                <option value="cancelada" <?= ($reserva['estado'] == 'cancelada') ? 'selected' : '' ?>>Cancelada</option>
            </select>

            <br><br>

            <textarea name="observaciones"><?= htmlspecialchars($reserva['observaciones'] ?? '') ?></textarea>

            <br><br>

            <button type="submit" name="actualizar">Guardar</button>
        </form>
    </td>
</tr>

<?php endwhile; ?>

<?php else: ?>
<tr>
    <td colspan="8">No hay reservas registradas.</td>
</tr>
<?php endif; ?>

</tbody>
</table>

</div>

</body>
</html>