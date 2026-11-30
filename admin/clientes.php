<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../includes/conexion.php");

// BUSCAR CLIENTES
$busqueda = mb_strtoupper(trim($_GET["buscar"] ?? ""), "UTF-8");
$cliente_id = isset($_GET["ver"]) ? intval($_GET["ver"]) : 0;

$sql = "
    SELECT
        c.id,
        c.nombre,
        c.apellido,
        c.ci,
        c.telefono,
        c.direccion,
        COUNT(DISTINCT pe.id) AS cantidad_compras,
        COALESCE(SUM(pe.total), 0) AS total_gastado
    FROM clientes c
    LEFT JOIN pedidos pe ON pe.cliente_id = c.id
";

if ($busqueda !== "") {
    $sql .= "
        WHERE UPPER( c.nombre) LIKE ?
        OR UPPER( c.apellido) LIKE ?
        OR UPPER( c.ci) LIKE ?
        OR UPPER(c.telefono) LIKE ?
    ";
}

$sql .= "
    GROUP BY c.id, c.nombre, c.apellido, c.ci,
             c.telefono, c.direccion
    ORDER BY c.id DESC
";

$stmt = $conn->prepare($sql);

if ($busqueda !== "") {
    $buscar = "%".$busqueda."%";
    $stmt->bind_param("ssss", $buscar, $buscar, $buscar, $buscar);
}

$stmt->execute();
$clientes = $stmt->get_result();

// DETECTAR POSIBLES CLIENTES DUPLICADOS
$listaDuplicados = [];

$resultadoDup = $conn->query("
    SELECT id, nombre, apellido, ci
    FROM clientes
    ORDER BY id ASC
");

$lista = [];

while ($fila = $resultadoDup->fetch_assoc()) {
    $lista[] = $fila;
}

for ($i = 0; $i < count($lista); $i++) {
    for ($j = $i + 1; $j < count($lista); $j++) {

        $a = $lista[$i];
        $b = $lista[$j];

        $ciA = preg_replace('/[^0-9]/', '', $a["ci"] ?? "");
        $ciB = preg_replace('/[^0-9]/', '', $b["ci"] ?? "");

        $nombreA = strtolower(trim(
            $a["nombre"] . " " . $a["apellido"]
        ));

        $nombreB = strtolower(trim(
            $b["nombre"] . " " . $b["apellido"]
        ));

        $mismoCarnet = (
            $ciA !== "" &&
            $ciB !== "" &&
            $ciA === $ciB
        );

        $carnetParecido = (
            $ciA !== "" &&
            $ciB !== "" &&
            abs(strlen($ciA) - strlen($ciB)) <= 1 &&
            levenshtein($ciA, $ciB) <= 1
        );

        $nombreParecido = (
            levenshtein($nombreA, $nombreB) <= 2
        );

        if ($mismoCarnet || ($carnetParecido && $nombreParecido)) {
            $listaDuplicados[] = [
                "a" => $a,
                "b" => $b,
                "motivo" => $mismoCarnet
                    ? "Mismo carnet"
                    : "Nombre y carnet parecidos"
            ];
        }
    }
}
// DATOS DEL CLIENTE SELECCIONADO
$cliente = null;
$pedidos = null;

if ($cliente_id > 0) {
    $stmtCliente = $conn->prepare("
        SELECT * FROM clientes WHERE id = ?
    ");
    $stmtCliente->bind_param("i", $cliente_id);
    $stmtCliente->execute();
    $cliente = $stmtCliente->get_result()->fetch_assoc();

    if ($cliente) {
        $stmtPedidos = $conn->prepare("
            SELECT * FROM pedidos
            WHERE cliente_id = ?
            ORDER BY fecha_pedido DESC
        ");
        $stmtPedidos->bind_param("i", $cliente_id);
        $stmtPedidos->execute();
        $pedidos = $stmtPedidos->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administrar clientes | Joyas Dayanna</title>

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
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 15px;
    margin: 20px 0;
}

.tarjeta {
    background: #191919;
    border: 1px solid #4d3c1d;
    border-radius: 12px;
    padding: 18px;
}

.tarjeta strong {
    display: block;
    color: #d6b45c;
    font-size: 23px;
    margin-top: 10px;
}

input {
    width: 100%;
    padding: 12px;
    border-radius: 7px;
    border: 1px solid #555;
    background: #191919;
    color: white;
    margin: 10px 0;
}

button, .boton {
    display: inline-block;
    background: #c6a34a;
    color: black;
    padding: 10px 15px;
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

.tabla-contenedor {
    overflow-x: auto;
    background: #191919;
    border-radius: 10px;
    margin-top: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #333;
    text-align: left;
}

th {
    color: #d6b45c;
    background: #222;
}

.estado {
    color: #d6b45c;
    font-weight: bold;
}

.pedido {
    background: #191919;
    border: 1px solid #4d3c1d;
    border-radius: 10px;
    padding: 15px;
    margin: 15px 0;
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

.datos {
    line-height: 1.8;
}

@media(max-width:600px) {
    body {
        padding: 12px;
    }
}
</style>
</head>

<body>
<div class="contenedor">

<?php if ($cliente): ?>

    <a class="boton volver" href="clientes.php">← Volver a clientes</a>

    <h1>Historial del cliente</h1>

    <div class="tarjeta datos">
        <h2>
            <?= htmlspecialchars($cliente["nombre"]." ".$cliente["apellido"]) ?>
        </h2>
        <p><b>Carnet:</b> <?= htmlspecialchars($cliente["ci"]) ?></p>
        <p><b>Teléfono:</b> <?= htmlspecialchars($cliente["telefono"]) ?></p>
        <p><b>Dirección:</b> <?= htmlspecialchars($cliente["direccion"]) ?></p>
    </div>

    <h2>Compras realizadas</h2>

    <?php if ($pedidos && $pedidos->num_rows > 0): ?>

        <?php while ($pedido = $pedidos->fetch_assoc()): ?>

            <div class="pedido">
                <h3>Pedido #<?= $pedido["id"] ?></h3>

                <p><b>Fecha:</b>
                    <?= htmlspecialchars($pedido["fecha_pedido"]) ?>
                </p>

                <p><b>Estado:</b>
                    <?= htmlspecialchars($pedido["estado"]) ?>
                </p>

                <p><b>Total del pedido:</b>
                    Bs <?= number_format((float)$pedido["total"], 2) ?>
                </p>

                <h3>Joyas compradas</h3>

                <?php
                $pedido_id = intval($pedido["id"]);

                $stmtDetalle = $conn->prepare("
                    SELECT
                        d.cantidad,
                        d.precio,
                        d.subtotal,
                        p.nombre,
                        p.imagen
                    FROM detalle_pedido d
                    INNER JOIN productos p ON p.id = d.producto_id
                    WHERE d.pedido_id = ?
                ");

                $stmtDetalle->bind_param("i", $pedido_id);
                $stmtDetalle->execute();
                $detalles = $stmtDetalle->get_result();
                ?>

                <?php if ($detalles->num_rows > 0): ?>

                    <?php while ($detalle = $detalles->fetch_assoc()): ?>

                        <div class="producto">

                            <?php
                            $imagen = $detalle["imagen"] ?? "";
                            $rutaImagen = "../" . ltrim($imagen, "/");
                            ?>

                            <?php if ($imagen !== ""): ?>
                                <img
                                    src="<?= htmlspecialchars($rutaImagen) ?>"
                                    alt="Joya"
                                    onerror="this.style.display='none'">
                            <?php endif; ?>

                            <div>
                                <b><?= htmlspecialchars($detalle["nombre"]) ?></b>
                                <p>Cantidad: <?= intval($detalle["cantidad"]) ?></p>
                                <p>Precio: Bs <?= number_format((float)$detalle["precio"], 2) ?></p>
                                <p>Subtotal: Bs <?= number_format((float)$detalle["subtotal"], 2) ?></p>
                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>
                    <p>No hay detalles registrados para este pedido.</p>
                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>
        <p>Este cliente todavía no tiene compras registradas.</p>
    <?php endif; ?>

<?php else: ?>

    <h1>Clientes - Joyas Dayanna</h1>
    <p>Administración y seguimiento de clientes.</p>
    

    <form method="GET">
        <input
            type="text"
            name="buscar"
            placeholder="Buscar por nombre, apellido, carnet o teléfono..."
          value="<?= htmlspecialchars($busqueda) ?>"
style="text-transform: uppercase;"

        <button
     type="submit">Buscar</button>
        <a href="clientes.php" class="boton volver">Limpiar</a>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Carnet</th>
                    <th>Teléfono</th>
                    <th>Compras</th>
                    <th>Total gastado</th>
                    <th>Historial</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($clientes->num_rows > 0): ?>

                <?php while ($c = $clientes->fetch_assoc()): ?>

                    <tr>
                        <td><?= $c["id"] ?></td>

                        <td>
                            <?= htmlspecialchars($c["nombre"]." ".$c["apellido"]) ?>
                        </td>

                        <td><?= htmlspecialchars($c["ci"]) ?></td>

                        <td><?= htmlspecialchars($c["telefono"]) ?></td>

                        <td>
                            <span class="estado">
                                <?= intval($c["cantidad_compras"]) ?>
                            </span>
                        </td>

                        <td>
                            Bs <?= number_format((float)$c["total_gastado"], 2) ?>
                        </td>

                        <td>
                            <a class="boton"
                               href="clientes.php?ver=<?= $c["id"] ?>">
                                Ver historial
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No se encontraron clientes.</td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

<?php endif; ?>

</div>
</body>
</html>