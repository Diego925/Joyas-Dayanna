<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../includes/conexion.php");

$buscar = trim($_GET["buscar"] ?? "");
$desde = $_GET["desde"] ?? "";
$hasta = $_GET["hasta"] ?? "";
$ver = isset($_GET["ver"]) ? intval($_GET["ver"]) : 0;

// RESUMEN GENERAL
$resumen = $conn->query("
    SELECT
        COUNT(*) AS cantidad,
        COALESCE(SUM(total), 0) AS ingresos
    FROM pedidos
")->fetch_assoc();

// FILTROS
$sql = "
    SELECT
        p.id,
        p.fecha_pedido,
        p.total,
        p.estado,
        c.nombre,
        c.apellido,
        c.ci
    FROM pedidos p
    LEFT JOIN clientes c ON c.id = p.cliente_id
    WHERE 1=1
";

$tipos = "";
$valores = [];

if ($buscar !== "") {
    $sql .= " AND (
        UPPER(c.nombre) LIKE ?
        OR UPPER(c.apellido) LIKE ?
        OR UPPER(c.ci) LIKE ?
    )";

    $texto = "%" . mb_strtoupper($buscar, "UTF-8") . "%";

    $tipos .= "sss";
    $valores[] = $texto;
    $valores[] = $texto;
    $valores[] = $texto;
}

if ($desde !== "") {
    $sql .= " AND DATE(p.fecha_pedido) >= ?";
    $tipos .= "s";
    $valores[] = $desde;
}

if ($hasta !== "") {
    $sql .= " AND DATE(p.fecha_pedido) <= ?";
    $tipos .= "s";
    $valores[] = $hasta;
}

$sql .= " ORDER BY p.fecha_pedido DESC";

$stmt = $conn->prepare($sql);

if ($tipos !== "") {
    $stmt->bind_param($tipos, ...$valores);
}

$stmt->execute();
$ventas = $stmt->get_result();

// DETALLE DE VENTA
$ventaDetalle = null;
$productos = null;
$pagos = null;

if ($ver > 0) {
    $stmtPagos = $conn->prepare("
        SELECT *
        FROM pagos
        WHERE pedido_id = ?
        ORDER BY fecha_pago DESC, id DESC
    ");

    $stmtPagos->bind_param("i", $ver);
    $stmtPagos->execute();
    $pagos = $stmtPagos->get_result();
}

if ($ver > 0) {
    $stmtVenta = $conn->prepare("
        SELECT p.*, c.nombre, c.apellido, c.ci, c.telefono
        FROM pedidos p
        LEFT JOIN clientes c ON c.id = p.cliente_id
        WHERE p.id = ?
    ");

    $stmtVenta->bind_param("i", $ver);
    $stmtVenta->execute();

    $ventaDetalle = $stmtVenta->get_result()->fetch_assoc();

    if ($ventaDetalle) {
        $stmtProductos = $conn->prepare("
            SELECT
                d.cantidad,
                d.precio,
                d.subtotal,
                pr.nombre AS producto,
                pr.imagen
            FROM detalle_pedido d
            INNER JOIN productos pr ON pr.id = d.producto_id
            WHERE d.pedido_id = ?
        ");

        $stmtProductos->bind_param("i", $ver);
        $stmtProductos->execute();
        $productos = $stmtProductos->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ventas | Joyas Dayanna</title>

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

h1, h2 {
    color: #d6b45c;
}

.tarjetas {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin: 20px 0;
}

.tarjeta {
    background: #191919;
    border: 1px solid #5a4722;
    border-radius: 12px;
    padding: 20px;
}

.tarjeta strong {
    display: block;
    color: #d6b45c;
    font-size: 25px;
    margin-top: 10px;
}

.filtros {
    background: #191919;
    padding: 18px;
    border-radius: 10px;
    margin: 20px 0;
}

input {
    padding: 12px;
    background: #101010;
    color: white;
    border: 1px solid #555;
    border-radius: 6px;
    margin: 5px;
}

button, .boton {
    display: inline-block;
    padding: 11px 15px;
    background: #c6a34a;
    color: black;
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

.tabla {
    overflow-x: auto;
    background: #191919;
    border-radius: 10px;
}

table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #333;
    text-align: left;
}

th {
    color: #d6b45c;
    background: #222;
}

.pedido {
    background: #191919;
    border: 1px solid #5a4722;
    padding: 18px;
    border-radius: 10px;
    margin: 20px 0;
}

.producto {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #333;
}

.producto img {
    width: 75px;
    height: 75px;
    object-fit: cover;
    border-radius: 8px;
}

@media(max-width:600px) {
    body {
        padding: 12px;
    }

    input {
        width: 100%;
        margin: 5px 0;
    }
}
</style>
</head>

<body>
<div class="contenedor">

<?php if ($ver > 0 && $ventaDetalle): ?>

    <a href="ventas.php" class="boton volver">← Volver a ventas</a>

    <h1>Detalle de venta #<?= $ventaDetalle["id"] ?></h1>

    <div class="pedido">
        <h2>Datos del cliente</h2>

        <p>
            <b>Nombre:</b>
            <?= htmlspecialchars(($ventaDetalle["nombre"] ?? "") . " " . ($ventaDetalle["apellido"] ?? "")) ?>
        </p>

        <p>
            <b>Carnet:</b>
            <?= htmlspecialchars($ventaDetalle["ci"] ?? "") ?>
        </p>

        <p>
            <b>Teléfono:</b>
            <?= htmlspecialchars($ventaDetalle["telefono"] ?? "") ?>
        </p>

        <p>
            <b>Fecha:</b>
            <?= htmlspecialchars($ventaDetalle["fecha_pedido"]) ?>
        </p>

        <p>
            <b>Estado:</b>
            <?= htmlspecialchars($ventaDetalle["estado"]) ?>
        </p>

        <h2>Productos vendidos</h2>

        <?php if ($productos && $productos->num_rows > 0): ?>

            <?php while ($pr = $productos->fetch_assoc()): ?>

                <div class="producto">

                    <?php if (!empty($pr["imagen"])): ?>
                        <img
                            src="<?= htmlspecialchars("../" . ltrim($pr["imagen"], "/")) ?>"
                            alt="Joya"
                            onerror="this.style.display='none'">
                    <?php endif; ?>

                    <div>
                        <b><?= htmlspecialchars($pr["producto"]) ?></b>
                        <p>Cantidad: <?= intval($pr["cantidad"]) ?></p>
                        <p>Precio: Bs <?= number_format((float)$pr["precio"], 2) ?></p>
                        <p>Subtotal: Bs <?= number_format((float)$pr["subtotal"], 2) ?></p>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>
            <p>No hay productos registrados en esta venta.</p>
        <?php endif; ?>

        <?php
$totalPagado = 0;

if ($pagos && $pagos->num_rows > 0) {
    while ($pago = $pagos->fetch_assoc()) {
        if (strtolower($pago["estado"]) !== "anulado") {
            $totalPagado += (float)$pago["monto"];
        }
    }

    $pagos->data_seek(0);
}

$saldo = max(0, (float)$ventaDetalle["total"] - $totalPagado);
?>

<div class="pedido">
    <h2>Historial de pagos</h2>

    <?php if ($pagos && $pagos->num_rows > 0): ?>

        <?php while ($pago = $pagos->fetch_assoc()): ?>

            <p>
                <b>Fecha:</b>
                <?= htmlspecialchars($pago["fecha_pago"]) ?>
            </p>

            <p>
                <b>Método:</b>
                <?= htmlspecialchars($pago["metodo_pago"]) ?>
            </p>

            <p>
                <b>Monto pagado:</b>
                Bs <?= number_format((float)$pago["monto"], 2) ?>
            </p>

            <p>
                <b>Estado:</b>
                <?= htmlspecialchars($pago["estado"]) ?>
            </p>

            <hr>

        <?php endwhile; ?>

    <?php else: ?>
        <p>Todavía no hay pagos registrados.</p>
    <?php endif; ?>

    <h3>Total de compra:
        Bs <?= number_format((float)$ventaDetalle["total"], 2) ?>
    </h3>

    <h3>Total pagado:
        Bs <?= number_format($totalPagado, 2) ?>
    </h3>

    <h2>
        Saldo pendiente:
        Bs <?= number_format($saldo, 2) ?>
    </h2>

    <?php if ($saldo <= 0): ?>
        <p style="color:#4caf50;">PAGO COMPLETADO</p>
    <?php else: ?>
        <p style="color:#d6b45c;">PAGO PENDIENTE</p>
    <?php endif; ?>
</div>
    </div>

<?php elseif ($ver > 0): ?>

    <h2>No se encontró esta venta.</h2>
    <a href="ventas.php" class="boton">Volver</a>

<?php else: ?>

    <h1>Ventas</h1>
    <p>Control de ventas de Joyas Dayanna</p>

    <div class="tarjetas">
        <div class="tarjeta">
            Total de pedidos
            <strong><?= intval($resumen["cantidad"]) ?></strong>
        </div>

        <div class="tarjeta">
            Total registrado
            <strong>
                Bs <?= number_format((float)$resumen["ingresos"], 2) ?>
            </strong>
        </div>
    </div>

    <form method="GET" class="filtros">

        <h2>Buscar ventas</h2>

        <input
            type="text"
            name="buscar"
            placeholder="Nombre, apellido o carnet"
            value="<?= htmlspecialchars($buscar) ?>"
            style="text-transform:uppercase;">

        <label>Desde:</label>
        <input type="date" name="desde"
               value="<?= htmlspecialchars($desde) ?>">

        <label>Hasta:</label>
        <input type="date" name="hasta"
               value="<?= htmlspecialchars($hasta) ?>">

        <button type="submit">Buscar</button>

        <a href="ventas.php" class="boton volver">Limpiar</a>

    </form>

    <div class="tabla">
        <table>
            <thead>
                <tr>
                    <th>N.º venta</th>
                    <th>Cliente</th>
                    <th>Carnet</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Detalle</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($ventas->num_rows > 0): ?>

                <?php while ($v = $ventas->fetch_assoc()): ?>

                    <tr>
                        <td>#<?= $v["id"] ?></td>

                        <td>
                            <?= htmlspecialchars(($v["nombre"] ?? "") . " " . ($v["apellido"] ?? "")) ?>
                        </td>

                        <td><?= htmlspecialchars($v["ci"] ?? "") ?></td>

                        <td><?= htmlspecialchars($v["fecha_pedido"]) ?></td>

                        <td>
                            Bs <?= number_format((float)$v["total"], 2) ?>
                        </td>

                        <td><?= htmlspecialchars($v["estado"]) ?></td>

                        <td>
                            <a class="boton"
                               href="ventas.php?ver=<?= $v["id"] ?>">
                                Ver venta
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No se encontraron ventas.</td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

<?php endif; ?>

</div>
</body>
</html>