<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../includes/conexion.php");

// ACTUALIZAR ESTADO
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["actualizar_estado"])) {

    $id = intval($_POST["pedido_id"]);
    $estado = $_POST["estado"];

    $estadosPermitidos = [
        "pendiente",
        "confirmado",
        "en preparacion",
        "enviado",
        "entregado",
        "cancelado"
    ];

    if (in_array($estado, $estadosPermitidos, true)) {
        $stmt = $conn->prepare("
            UPDATE pedidos SET estado = ? WHERE id = ?
        ");

        $stmt->bind_param("si", $estado, $id);
        $stmt->execute();
    }

    header("Location: pedidos.php?ver=" . $id);
    exit;
}

$buscar = trim($_GET["buscar"] ?? "");
$ver = intval($_GET["ver"] ?? 0);

// LISTADO DE PEDIDOS
$sql = "
    SELECT
        p.id,
        p.fecha_pedido,
        p.total,
        p.estado,
        c.nombre,
        c.apellido,
        c.ci,
        c.telefono
    FROM pedidos p
    LEFT JOIN clientes c ON c.id = p.cliente_id
    WHERE 1=1
";

$tipos = "";
$valores = [];

if ($buscar !== "") {
    $sql .= "
        AND (
            UPPER(c.nombre) LIKE ?
            OR UPPER(c.apellido) LIKE ?
            OR UPPER(c.ci) LIKE ?
            OR UPPER(c.telefono) LIKE ?
        )
    ";

    $texto = "%" . mb_strtoupper($buscar, "UTF-8") . "%";

    $tipos = "ssss";
    $valores = [$texto, $texto, $texto, $texto];
}

$sql .= " ORDER BY p.fecha_pedido DESC";

$stmt = $conn->prepare($sql);

if ($tipos !== "") {
    $stmt->bind_param($tipos, ...$valores);
}

$stmt->execute();
$pedidos = $stmt->get_result();

// DETALLE
$pedido = null;
$detalles = null;
$pagos = null;

if ($ver > 0) {

    $stmtPedido = $conn->prepare("
        SELECT p.*, c.nombre, c.apellido, c.ci,
               c.telefono, c.direccion
        FROM pedidos p
        LEFT JOIN clientes c ON c.id = p.cliente_id
        WHERE p.id = ?
    ");

    $stmtPedido->bind_param("i", $ver);
    $stmtPedido->execute();

    $pedido = $stmtPedido->get_result()->fetch_assoc();

    if ($pedido) {

        $stmtDetalle = $conn->prepare("
            SELECT d.*, pr.nombre AS producto, pr.imagen
            FROM detalle_pedido d
            INNER JOIN productos pr ON pr.id = d.producto_id
            WHERE d.pedido_id = ?
        ");

        $stmtDetalle->bind_param("i", $ver);
        $stmtDetalle->execute();
        $detalles = $stmtDetalle->get_result();

        $stmtPagos = $conn->prepare("
            SELECT *
            FROM pagos
            WHERE pedido_id = ?
            ORDER BY fecha_pago DESC
        ");

        $stmtPagos->bind_param("i", $ver);
        $stmtPagos->execute();
        $pagos = $stmtPagos->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pedidos | Joyas Dayanna</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 20px;
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
}

.contenedor {
    max-width: 1250px;
    margin: auto;
}

h1, h2, h3 {
    color: #d6b45c;
}

.tarjeta, .pedido {
    background: #191919;
    border: 1px solid #5a4722;
    border-radius: 12px;
    padding: 18px;
    margin: 18px 0;
}

.tabla {
    overflow-x: auto;
    background: #191919;
    border-radius: 10px;
    margin-top: 20px;
}

table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #333;
    text-align: left;
}

th {
    background: #222;
    color: #d6b45c;
}

input, select {
    padding: 12px;
    background: #101010;
    color: white;
    border: 1px solid #555;
    border-radius: 6px;
    margin: 5px;
}

button, .boton {
    display: inline-block;
    background: #c6a34a;
    color: black;
    padding: 11px 15px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    font-weight: bold;
}

.volver {
    background: #333;
    color: white;
}

.producto {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #333;
}

.producto img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

@media(max-width:600px) {
    body {
        padding: 12px;
    }

    input, select {
        width: 100%;
        margin: 5px 0;
    }
}
</style>
</head>

<body>
<div class="contenedor">

<?php if ($ver > 0 && $pedido): ?>

    <a href="pedidos.php" class="boton volver">← Volver</a>

    <h1>Pedido #<?= $pedido["id"] ?></h1>

    <div class="pedido">

        <h2>Datos del cliente</h2>

        <p><b>Nombre:</b>
            <?= htmlspecialchars(($pedido["nombre"] ?? "") . " " . ($pedido["apellido"] ?? "")) ?>
        </p>

        <p><b>Carnet:</b>
            <?= htmlspecialchars($pedido["ci"] ?? "") ?>
        </p>

        <p><b>Teléfono:</b>
            <?= htmlspecialchars($pedido["telefono"] ?? "") ?>
        </p>

        <p><b>Dirección:</b>
            <?= htmlspecialchars($pedido["direccion"] ?? "") ?>
        </p>

        <p><b>Fecha:</b>
            <?= htmlspecialchars($pedido["fecha_pedido"]) ?>
        </p>

        <h2>Estado del pedido</h2>

        <form method="POST">

            <input type="hidden" name="pedido_id"
                   value="<?= $pedido["id"] ?>">

            <select name="estado" required>
                <?php
                $estados = [
                    "pendiente",
                    "confirmado",
                    "en preparacion",
                    "enviado",
                    "entregado",
                    "cancelado"
                ];
                ?>

                <?php foreach ($estados as $estado): ?>
                    <option value="<?= $estado ?>"
                        <?= $pedido["estado"] === $estado ? "selected" : "" ?>>
                        <?= ucfirst($estado) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="actualizar_estado">
                Actualizar estado
            </button>

        </form>

    </div>

    <div class="pedido">

        <h2>Productos del pedido</h2>

        <?php if ($detalles && $detalles->num_rows > 0): ?>

            <?php while ($d = $detalles->fetch_assoc()): ?>

                <div class="producto">

                    <?php if (!empty($d["imagen"])): ?>
                        <img
                            src="<?= htmlspecialchars("../" . ltrim($d["imagen"], "/")) ?>"
                            alt="Joya"
                            onerror="this.style.display='none'">
                    <?php endif; ?>

                    <div>
                        <b><?= htmlspecialchars($d["producto"]) ?></b>
                        <p>Cantidad: <?= intval($d["cantidad"]) ?></p>
                        <p>Precio: Bs <?= number_format((float)$d["precio"], 2) ?></p>
                        <p>Subtotal: Bs <?= number_format((float)$d["subtotal"], 2) ?></p>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>
            <p>No hay productos registrados.</p>
        <?php endif; ?>

        <h2>Total: Bs <?= number_format((float)$pedido["total"], 2) ?></h2>

    </div>

    <div class="pedido">

        <h2>Pagos del pedido</h2>

        <?php if ($pagos && $pagos->num_rows > 0): ?>

            <?php while ($p = $pagos->fetch_assoc()): ?>

                <p><b>Método:</b>
                    <?= htmlspecialchars($p["metodo_pago"]) ?>
                </p>

                <p><b>Monto:</b>
                    Bs <?= number_format((float)$p["monto"], 2) ?>
                </p>

                <p><b>Estado:</b>
                    <?= htmlspecialchars($p["estado"]) ?>
                </p>

                <p><b>Fecha:</b>
                    <?= htmlspecialchars($p["fecha_pago"]) ?>
                </p>

                <hr>

            <?php endwhile; ?>

        <?php else: ?>
            <p>No hay pagos registrados.</p>
        <?php endif; ?>

    </div>

<?php elseif ($ver > 0): ?>

    <h2>No se encontró el pedido.</h2>
    <a href="pedidos.php" class="boton">Volver</a>

<?php else: ?>

    <h1>Gestión de pedidos</h1>
    <p>Administración de pedidos de Joyas Dayanna.</p>

    <form method="GET">

        <input
            type="text"
            name="buscar"
            placeholder="Buscar cliente o carnet..."
            value="<?= htmlspecialchars($buscar) ?>"
            style="text-transform:uppercase;">

        <button type="submit">Buscar</button>

        <a href="pedidos.php" class="boton volver">Limpiar</a>

    </form>

    <div class="tabla">

        <table>
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Cliente</th>
                    <th>Carnet</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($pedidos->num_rows > 0): ?>

                <?php while ($p = $pedidos->fetch_assoc()): ?>

                    <tr>
                        <td>#<?= $p["id"] ?></td>

                        <td>
                            <?= htmlspecialchars(($p["nombre"] ?? "") . " " . ($p["apellido"] ?? "")) ?>
                        </td>

                        <td><?= htmlspecialchars($p["ci"] ?? "") ?></td>

                        <td><?= htmlspecialchars($p["fecha_pedido"]) ?></td>

                        <td>Bs <?= number_format((float)$p["total"], 2) ?></td>

                        <td><?= htmlspecialchars($p["estado"]) ?></td>

                        <td>
                            <a class="boton"
                               href="pedidos.php?ver=<?= $p["id"] ?>">
                                Ver pedido
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No hay pedidos registrados.</td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

<?php endif; ?>

</div>
</body>
</html>