<?php
session_start();
require_once "../includes/conexion.php";

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

$pedido_id = (int)($_GET['id'] ?? 0);

if ($pedido_id <= 0) {
    die("Pedido no válido.");
}

// Consultar pedido y cliente
$stmt = $conn->prepare("
    SELECT p.id, p.fecha_pedido, p.total, p.estado,
           c.nombre, c.apellido, c.ci, c.telefono, c.direccion
    FROM pedidos p
    LEFT JOIN clientes c ON p.cliente_id = c.id
    WHERE p.id = ?
");

$stmt->bind_param("i", $pedido_id);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$pedido) {
    die("El pedido no existe.");
}

// Consultar productos del pedido
$stmt = $conn->prepare("
    SELECT d.cantidad, d.precio, d.subtotal,
           pr.nombre, pr.gramos
    FROM detalle_pedido d
    LEFT JOIN productos pr ON d.producto_id = pr.id
    WHERE d.pedido_id = ?
");

$stmt->bind_param("i", $pedido_id);
$stmt->execute();
$productos = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detalle del pedido | DAYANNA</title>

<style>
    @media print {

    body {
        background: white !important;
        color: black !important;
    }

    header {
        background: white !important;
        color: black !important;
        border-bottom: 2px solid black;
    }

    header h1 {
        color: black !important;
    }

    header p {
        color: black !important;
    }

    .volver,
    .imprimir,
    footer {
        display: none !important;
    }

    .tarjeta {
        background: white !important;
        color: black !important;
        border: 1px solid black;
    }

    .dato {
        background: white !important;
        color: black !important;
        border: 1px solid #ccc;
    }

    h2, h3 {
        color: black !important;
    }

    table {
        background: white !important;
        color: black !important;
    }

    th {
        background: #ddd !important;
        color: black !important;
    }

    td {
        color: black !important;
        border-bottom: 1px solid #ccc;
    }

    .total {
        color: black !important;
    }
}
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
    max-width: 1100px;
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
.imprimir {
    display: inline-block;
    background: #d4af37;
    color: black;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    margin-bottom: 20px;
}

.imprimir:hover {
    background: #f1d36b;
}

@media print {

    body {
        background: white !important;
        color: black !important;
    }

    header {
        background: white !important;
        color: black !important;
        border-bottom: 2px solid black;
    }

    header h1 {
        color: black !important;
    }

    header p {
        color: black !important;
    }

    .volver,
    .imprimir,
    footer {
        display: none !important;
    }

    .tarjeta {
        background: white !important;
        color: black !important;
        border: 1px solid black;
    }

    .dato {
        background: white !important;
        color: black !important;
        border: 1px solid #ccc;
    }

    h2, h3 {
        color: black !important;
    }

    table {
        background: white !important;
        color: black !important;
    }

    th {
        background: #ddd !important;
        color: black !important;
    }

    td {
        color: black !important;
        border-bottom: 1px solid #ccc;
    }

    .total {
        color: black !important;
    }
}
.tarjeta {
    background: #1c1c1c;
    border: 1px solid #d4af37;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 25px;
}

h2, h3 {
    color: #d4af37;
}

.datos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
}

.dato {
    background: #252525;
    padding: 15px;
    border-radius: 8px;
}

.tabla-contenedor {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 700px;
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

.total {
    text-align: right;
    font-size: 24px;
    color: #d4af37;
    font-weight: bold;
    margin-top: 25px;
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
    <p>Detalle de compra</p>
</header>

<div class="contenedor">

<button onclick="window.print()" class="imprimir">
    🖨️ Imprimir comprobante
</button>
<div class="tarjeta">

<h2>Pedido N° <?= (int)$pedido['id'] ?></h2>

<div class="datos">

<div class="dato">
<strong>Cliente:</strong><br>
<?= htmlspecialchars(($pedido['nombre'] ?? '') . ' ' . ($pedido['apellido'] ?? '')) ?>
</div>

<div class="dato">
<strong>CI:</strong><br>
<?= htmlspecialchars($pedido['ci'] ?? '') ?>
</div>

<div class="dato">
<strong>Teléfono:</strong><br>
<?= htmlspecialchars($pedido['telefono'] ?? '') ?>
</div>

<div class="dato">
<strong>Dirección:</strong><br>
<?= htmlspecialchars($pedido['direccion'] ?? '') ?>
</div>

<div class="dato">
<strong>Fecha:</strong><br>
<?= htmlspecialchars($pedido['fecha_pedido'] ?? '') ?>
</div>

<div class="dato">
<strong>Estado:</strong><br>
<?= htmlspecialchars($pedido['estado'] ?? '') ?>
</div>

</div>
</div>

<div class="tarjeta">

<h2>Productos comprados</h2>

<div class="tabla-contenedor">

<table>

<thead>
<tr>
    <th>Producto</th>
    <th>Gramaje</th>
    <th>Cantidad</th>
    <th>Precio unitario</th>
    <th>Subtotal</th>
</tr>
</thead>

<tbody>

<?php if ($productos && $productos->num_rows > 0): ?>

<?php while ($producto = $productos->fetch_assoc()): ?>

<tr>

<td><?= htmlspecialchars($producto['nombre'] ?? 'Producto') ?></td>

<td><?= number_format((float)$producto['gramos'], 2) ?> g</td>

<td><?= (int)$producto['cantidad'] ?></td>

<td><?= number_format((float)$producto['precio'], 2) ?> Bs</td>

<td><?= number_format((float)$producto['subtotal'], 2) ?> Bs</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="5">No hay productos registrados.</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>

<div class="total">
Total: <?= number_format((float)$pedido['total'], 2) ?> Bs
</div>

</div>

</div>

<footer>
Joyas Dayanna | diseño exclusivos en oro 18 kltes.
</footer>

</body>
</html>