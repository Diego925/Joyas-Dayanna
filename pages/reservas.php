<?php
session_start();
require_once "../includes/conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $ci = trim($_POST['ci']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $producto_id = intval($_POST['producto_id']);
    $cantidad = intval($_POST['cantidad']);
    $fecha_reserva = $_POST['fecha_reserva'];
    $observaciones = trim($_POST['observaciones']);

    if ($cantidad < 1) {
        $mensaje = "La cantidad debe ser mayor a cero.";
    } else {

        $stmt = $conn->prepare("SELECT id, stock FROM productos WHERE id=? AND estado='activo'");
        $stmt->bind_param("i", $producto_id);
        $stmt->execute();
        $producto = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$producto) {
            $mensaje = "El producto no existe.";
        } else {

            $stmt = $conn->prepare(
                "INSERT INTO clientes (nombre, apellido, telefono, ci, direccion)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param("sssss", $nombre, $apellido, $telefono, $ci, $direccion);

            if ($stmt->execute()) {

                $cliente_id = $conn->insert_id;
                $stmt->close();

                $estado = "pendiente";

                $stmt = $conn->prepare(
                    "INSERT INTO reservas
                    (cliente_id, producto_id, fecha_reserva, cantidad, estado, observaciones)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "iisiss",
                    $cliente_id,
                    $producto_id,
                    $fecha_reserva,
                    $cantidad,
                    $estado,
                    $observaciones
                );

                if ($stmt->execute()) {
                    $mensaje = "¡Reserva registrada correctamente! La joyería se comunicará contigo.";
                } else {
                    $mensaje = "Error al guardar la reserva: " . $stmt->error;
                }

                $stmt->close();

            } else {
                $mensaje = "Error al registrar el cliente: " . $stmt->error;
            }
        }
    }
}

$productos = $conn->query(
    "SELECT id, nombre, precio, gramos, stock
     FROM productos
     WHERE estado='activo'
     ORDER BY nombre ASC"
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reservar - DAYANNA</title>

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
}

.contenedor {
    max-width: 650px;
    margin: 30px auto;
    padding: 25px;
    background: #1c1c1c;
    border-radius: 12px;
}

h2 {
    color: #d4af37;
    text-align: center;
}

label {
    display: block;
    margin-top: 15px;
    margin-bottom: 7px;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    box-sizing: border-box;
    border-radius: 6px;
    border: 1px solid #555;
    background: #333;
    color: white;
}

button {
    width: 100%;
    margin-top: 25px;
    padding: 14px;
    background: #d4af37;
    color: black;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #f0cf62;
}

.mensaje {
    background: #333;
    padding: 15px;
    border: 1px solid #d4af37;
    margin-bottom: 20px;
    border-radius: 6px;
}

.volver {
    display: inline-block;
    margin-top: 20px;
    color: #d4af37;
    text-decoration: none;
}
</style>
</head>

<body>

<header>
    <h1>💎 Joyas Dayanna</h1>
    <p>Diseño exclusivo en oro 18 kltes.</p>
</header>

<div class="contenedor">

<h2>Reservar una joya</h2>

<?php if ($mensaje != ""): ?>
    <div class="mensaje">
        <?= htmlspecialchars($mensaje) ?>
    </div>
<?php endif; ?>

<form method="POST">

<label>Nombre:</label>
<input type="text" name="nombre" required>

<label>Apellido:</label>
<input type="text" name="apellido" required>

<label>CI:</label>
<input type="text" name="ci" required>

<label>Teléfono:</label>
<input type="text" name="telefono" required>

<label>Dirección:</label>
<input type="text" name="direccion" required>

<label>Seleccionar joya:</label>

<select name="producto_id" required>
<option value="">Seleccione un producto</option>

<?php while ($p = $productos->fetch_assoc()): ?>

<option value="<?= $p['id'] ?>">
    <?= htmlspecialchars($p['nombre']) ?>
    - Bs <?= $p['precio'] ?>
    - <?= $p['gramos'] ?> g
</option>

<?php endwhile; ?>

</select>

<label>Cantidad:</label>
<input type="number" name="cantidad" min="1" value="1" required>

<label>Fecha de reserva:</label>
<input type="date" name="fecha_reserva" min="<?= date('Y-m-d') ?>" required>

<label>Observaciones:</label>
<textarea name="observaciones" rows="4"></textarea>

<button type="submit">💎 Confirmar reserva</button>

</form>

<a href="catalogo.php" class="volver">← Volver al catálogo</a>

</div>

</body>
</html>