<?php
session_start();
include("../includes/conexion.php");

$titulo = "Administrar Reservas";

// Actualizar estado
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"], $_POST["estado"])) {
    $id = (int) $_POST["id"];
    $estado = $_POST["estado"];

    $estadosPermitidos = ["pendiente", "confirmada", "atendida", "cancelada"];

    if (in_array($estado, $estadosPermitidos, true)) {
        $stmt = $conn->prepare("UPDATE reservas SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $estado, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: reservas.php");
    exit;
}

// Buscar reservas
$buscar = trim($_GET["buscar"] ?? "");

$sql = "
    SELECT
        r.id,
        r.cliente_id,
        r.producto_id,
        r.fecha_reserva,
        r.cantidad,
        r.estado,
        r.observaciones,
        c.nombre AS nombre_cliente,
        c.apellido AS apellido_cliente,
        c.ci,
        p.nombre AS nombre_producto,
        p.imagen AS imagen_producto
    FROM reservas r
    LEFT JOIN clientes c ON r.cliente_id = c.id
    LEFT JOIN productos p ON r.producto_id = p.id
";

if ($buscar !== "") {
    $sql .= "
        WHERE UPPER(CONCAT(c.nombre, ' ', c.apellido)) LIKE ?
        OR UPPER(p.nombre) LIKE ?
        OR CAST(r.id AS CHAR) LIKE ?
    ";
}

$sql .= " ORDER BY r.id DESC";

$stmt = $conn->prepare($sql);

if ($buscar !== "") {
    $busqueda = "%" . mb_strtoupper($buscar, "UTF-8") . "%";
    $stmt->bind_param("sss", $busqueda, $busqueda, $busqueda);
}

$stmt->execute();
$reservas = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas | Joyas Dayanna</title>

<style>
body {
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
    padding: 20px;
}
h1 {
    color: #d4af37;
}
.contenedor {
    overflow-x: auto;
    background: #171717;
    padding: 20px;
    border-radius: 12px;
}
input, select, button {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #d4af37;
    margin: 4px;
}
input {
    width: 220px;
}
button {
    background: #d4af37;
    cursor: pointer;
    font-weight: bold;
}
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #444;
    text-align: left;
}
th {
    color: #d4af37;
}
a {
    color: #d4af37;
}
.estado-form {
    display: flex;
    align-items: center;
}
.foto-joya {
    width: 85px;
    height: 85px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #d4af37;
}
.sin-foto {
    width: 85px;
    height: 85px;
    background: #292929;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    color: #aaa;
    font-size: 12px;
    text-align: center;
}
</style>
</head>

<body>

<h1>Administración de Reservas</h1>
<p>Gestiona las reservas de Joyas Dayanna.</p>

<form method="GET">
    <input
        type="text"
        name="buscar"
        placeholder="Buscar cliente o producto"
        value="<?php echo htmlspecialchars($buscar); ?>"
        style="text-transform:uppercase;"
    >
    <button type="submit">Buscar</button>
    <a href="reservas.php">Mostrar todas</a>
</form>

<div class="contenedor">
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Cliente</th>
    <th>Carnet</th>
    <th>Foto</th>
    <th>Producto</th>
    <th>Fecha</th>
    <th>Cantidad</th>
    <th>Observaciones</th>
    <th>Estado</th>
    <th>Acción</th>
</tr>
</thead>

<tbody>
<?php if ($reservas->num_rows > 0): ?>
    <?php while ($r = $reservas->fetch_assoc()): ?>
    <tr>
        <td><?php echo $r["id"]; ?></td>

        <td>
            <?php echo htmlspecialchars(
                ($r["nombre_cliente"] ?? "") . " " .
                ($r["apellido_cliente"] ?? "")
            ); ?>
        </td>

        <td><?php echo htmlspecialchars($r["ci"] ?? ""); ?></td>

        <td>
            <?php if (!empty($r["imagen_producto"])): ?>
                <img
                    class="foto-joya"
                    src="../assets/img/productos/<?php echo htmlspecialchars($r["imagen_producto"]); ?>"
                    alt="Foto de la joya"
                >
            <?php else: ?>
                <div class="sin-foto">Sin foto</div>
            <?php endif; ?>
        </td>

        <td><?php echo htmlspecialchars($r["nombre_producto"] ?? ""); ?></td>

        <td><?php echo htmlspecialchars($r["fecha_reserva"]); ?></td>

        <td><?php echo (int)$r["cantidad"]; ?></td>

        <td><?php echo htmlspecialchars($r["observaciones"] ?? ""); ?></td>

        <td><?php echo htmlspecialchars($r["estado"]); ?></td>

        <td>
            <form method="POST" class="estado-form">
                <input type="hidden" name="id" value="<?php echo $r["id"]; ?>">

                <select name="estado">
                    <option value="pendiente" <?php echo $r["estado"] === "pendiente" ? "selected" : ""; ?>>Pendiente</option>
                    <option value="confirmada" <?php echo $r["estado"] === "confirmada" ? "selected" : ""; ?>>Confirmada</option>
                    <option value="atendida" <?php echo $r["estado"] === "atendida" ? "selected" : ""; ?>>Atendida</option>
                    <option value="cancelada" <?php echo $r["estado"] === "cancelada" ? "selected" : ""; ?>>Cancelada</option>
                </select>

                <button type="submit">Guardar</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="10">No hay reservas registradas.</td>
    </tr>
<?php endif; ?>
</tbody>
</table>
</div>

<br>
<a href="panel.php">← Volver al panel</a>

</body>
</html>