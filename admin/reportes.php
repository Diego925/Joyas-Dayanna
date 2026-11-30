<?php
session_start();
include("../includes/conexion.php");

// ======================================
// 1. CONFIGURAR FILTROS DE FECHA
// ======================================

$tipoFiltro = $_GET["tipo"] ?? "dia";

$fecha = $_GET["fecha"] ?? date("Y-m-d");
$mes = $_GET["mes"] ?? date("Y-m");
$anio = $_GET["anio"] ?? date("Y");

// Validar tipo de filtro
if (!in_array($tipoFiltro, ["dia", "mes", "anio"])) {
    $tipoFiltro = "dia";
}

// Obtener fecha inicial y final
if ($tipoFiltro === "mes") {
    if (!preg_match('/^\d{4}-\d{2}$/', $mes) || !strtotime($mes . "-01")) {
        $mes = date("Y-m");
    }

    $inicio = $mes . "-01";
    $fin = date("Y-m-t", strtotime($inicio));

} elseif ($tipoFiltro === "anio") {
    if (!preg_match('/^\d{4}$/', $anio)) {
        $anio = date("Y");
    }

    $inicio = $anio . "-01-01";
    $fin = $anio . "-12-31";

} else {
    $fechaValida = DateTime::createFromFormat("Y-m-d", $fecha);

    if (!$fechaValida || $fechaValida->format("Y-m-d") !== $fecha) {
        $fecha = date("Y-m-d");
    }

    $inicio = $fecha;
    $fin = $fecha;
}

// ======================================
// 2. FUNCIONES PARA CONSULTAR LA BD
// ======================================

function consultarFila($conn, $sql, $inicio, $fin) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $inicio, $fin);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $fila = $resultado->fetch_assoc();

    $stmt->close();

    return $fila;
}

function consultarFilas($conn, $sql, $inicio, $fin) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $inicio, $fin);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $filas = $resultado->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $filas;
}

function escapar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}

// ======================================
// 3. RESUMEN DE VENTAS Y PEDIDOS
// ======================================

$resumenVentas = consultarFila($conn, "
    SELECT
        COALESCE(SUM(total), 0) AS total_ventas,
        COUNT(*) AS cantidad_pedidos
    FROM pedidos
    WHERE DATE(fecha_pedido) BETWEEN ? AND ?
    AND LOWER(estado) != 'cancelado'
", $inicio, $fin);

$totalVentas = $resumenVentas["total_ventas"] ?? 0;
$totalPedidos = $resumenVentas["cantidad_pedidos"] ?? 0;

// Pedidos cancelados
$resumenCancelados = consultarFila($conn, "
    SELECT COUNT(*) AS total
    FROM pedidos
    WHERE DATE(fecha_pedido) BETWEEN ? AND ?
    AND LOWER(estado) = 'cancelado'
", $inicio, $fin);

$totalCancelados = $resumenCancelados["total"] ?? 0;

// ======================================
// 4. CLIENTES REGISTRADOS
// ======================================

$resultadoClientes = $conn->query("
    SELECT COUNT(*) AS total
    FROM clientes
");

$totalClientes = 0;

if ($resultadoClientes) {
    $totalClientes = $resultadoClientes->fetch_assoc()["total"];
}

// ======================================
// 5. PAGOS RECIBIDOS EN EL PERÍODO
// ======================================

$resumenPagos = consultarFila($conn, "
    SELECT COALESCE(SUM(monto), 0) AS total
    FROM pagos
    WHERE DATE(fecha_pago) BETWEEN ? AND ?
    AND LOWER(estado) != 'anulado'
", $inicio, $fin);

$totalPagos = $resumenPagos["total"] ?? 0;

// ======================================
// 6. SALDOS PENDIENTES DE LOS PEDIDOS
// ======================================

$resumenSaldos = consultarFila($conn, "
    SELECT COALESCE(SUM(
        GREATEST(
            p.total - COALESCE((
                SELECT SUM(pa.monto)
                FROM pagos pa
                WHERE pa.pedido_id = p.id
                AND LOWER(pa.estado) != 'anulado'
            ), 0),
            0
        )
    ), 0) AS saldo
    FROM pedidos p
    WHERE DATE(p.fecha_pedido) BETWEEN ? AND ?
    AND LOWER(p.estado) != 'cancelado'
", $inicio, $fin);

$totalSaldos = $resumenSaldos["saldo"] ?? 0;

// ======================================
// 7. RESERVAS DEL PERÍODO
// ======================================

$resumenReservas = consultarFila($conn, "
    SELECT COUNT(*) AS total
    FROM reservas
    WHERE DATE(fecha_reserva) BETWEEN ? AND ?
", $inicio, $fin);

$totalReservas = $resumenReservas["total"] ?? 0;

// ======================================
// 8. PRODUCTOS MÁS VENDIDOS
// ======================================

$productosVendidos = consultarFilas($conn, "
    SELECT
        pr.nombre,
        SUM(dp.cantidad) AS unidades,
        SUM(dp.subtotal) AS total
    FROM detalle_pedido dp
    INNER JOIN pedidos p ON p.id = dp.pedido_id
    INNER JOIN productos pr ON pr.id = dp.producto_id
    WHERE DATE(p.fecha_pedido) BETWEEN ? AND ?
    AND LOWER(p.estado) != 'cancelado'
    GROUP BY pr.id, pr.nombre
    ORDER BY unidades DESC
    LIMIT 10
", $inicio, $fin);

// ======================================
// 9. MEJORES CLIENTES DEL PERÍODO
// ======================================

$mejoresClientes = consultarFilas($conn, "
    SELECT
        c.nombre,
        c.apellido,
        c.ci,
        COUNT(p.id) AS pedidos,
        SUM(p.total) AS total_comprado
    FROM pedidos p
    INNER JOIN clientes c ON c.id = p.cliente_id
    WHERE DATE(p.fecha_pedido) BETWEEN ? AND ?
    AND LOWER(p.estado) != 'cancelado'
    GROUP BY c.id, c.nombre, c.apellido, c.ci
    ORDER BY total_comprado DESC
    LIMIT 10
", $inicio, $fin);

// ======================================
// 10. PEDIDOS POR ESTADO
// ======================================

$pedidosEstado = consultarFilas($conn, "
    SELECT
        estado,
        COUNT(*) AS cantidad
    FROM pedidos
    WHERE DATE(fecha_pedido) BETWEEN ? AND ?
    GROUP BY estado
    ORDER BY cantidad DESC
", $inicio, $fin);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reportes | Joyas Dayanna</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #0b0b0b;
            color: white;
            font-family: Arial, sans-serif;
        }

        .contenedor {
            max-width: 1250px;
            margin: auto;
        }

        h1 {
            color: #d4af37;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitulo {
            text-align: center;
            color: #aaa;
            margin-bottom: 30px;
        }

        .seccion {
            background: #171717;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #333;
            margin-bottom: 25px;
        }

        h2 {
            color: #d4af37;
            margin-top: 0;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #ddd;
        }

        select,
        input {
            padding: 12px;
            border-radius: 7px;
            border: 1px solid #555;
            background: #222;
            color: white;
            width: 100%;
            max-width: 300px;
            margin-bottom: 15px;
        }

        .boton {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            background: #d4af37;
            color: black;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .boton:hover {
            background: #f0d46c;
        }

        .resumen {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .tarjeta {
            background: #171717;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 22px;
            text-align: center;
        }

        .tarjeta .icono {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .tarjeta h3 {
            color: #bbb;
            font-size: 15px;
            margin: 5px 0 12px;
        }

        .tarjeta p {
            color: #d4af37;
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #333;
            text-align: left;
        }

        th {
            color: #d4af37;
            background: #222;
        }

        tr:hover {
            background: #202020;
        }

        .sin-datos {
            color: #aaa;
            padding: 15px 0;
        }

        .botones {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .boton-secundario {
            background: #333;
            color: white;
            border: 1px solid #555;
        }

        @media print {
            body {
                background: white;
                color: black;
                padding: 10px;
            }

            .seccion, .tarjeta {
                background: white;
                color: black;
                border: 1px solid #ccc;
                break-inside: avoid;
            }

            h1, h2, .tarjeta p, th {
                color: #8a6d16;
            }

            .no-imprimir {
                display: none !important;
            }

            th {
                background: #eee;
            }

            td {
                border-color: #ccc;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>📊 Reportes y Estadísticas</h1>

    <p class="subtitulo">
        Joyas Dayanna - Diseño exclusivo en oro 18 Kltes
    </p>

    <!-- FILTROS -->

    <div class="seccion no-imprimir">

        <h2>📅 Filtrar reportes</h2>

        <form method="GET">

            <label>Seleccionar período:</label>

            <select name="tipo" id="tipo" onchange="mostrarFiltro()">

                <option value="dia" <?php echo $tipoFiltro === "dia" ? "selected" : ""; ?>>
                    Día
                </option>

                <option value="mes" <?php echo $tipoFiltro === "mes" ? "selected" : ""; ?>>
                    Mes
                </option>

                <option value="anio" <?php echo $tipoFiltro === "anio" ? "selected" : ""; ?>>
                    Año
                </option>

            </select>

            <div id="filtroDia">
                <label>Seleccionar día:</label>
                <input type="date" name="fecha"
                    value="<?php echo escapar($fecha); ?>">
            </div>

            <div id="filtroMes">
                <label>Seleccionar mes:</label>
                <input type="month" name="mes"
                    value="<?php echo escapar($mes); ?>">
            </div>

            <div id="filtroAnio">
                <label>Seleccionar año:</label>
                <input type="number" name="anio"
                    min="2020" max="2100"
                    value="<?php echo escapar($anio); ?>">
            </div>

            <button type="submit" class="boton">
                Consultar reporte
            </button>

        </form>

    </div>

    <!-- PERÍODO CONSULTADO -->

    <div class="seccion">
        <h2>Período consultado</h2>

        <p>
            Desde: <strong><?php echo escapar($inicio); ?></strong>
        </p>

        <p>
            Hasta: <strong><?php echo escapar($fin); ?></strong>
        </p>
    </div>

    <!-- RESUMEN -->

    <div class="resumen">

        <div class="tarjeta">
            <div class="icono">💰</div>
            <h3>Ventas del período</h3>
            <p>Bs <?php echo number_format($totalVentas, 2); ?></p>
        </div>

        <div class="tarjeta">
            <div class="icono">🛒</div>
            <h3>Pedidos realizados</h3>
            <p><?php echo (int)$totalPedidos; ?></p>
        </div>

        <div class="tarjeta">
            <div class="icono">❌</div>
            <h3>Pedidos cancelados</h3>
            <p><?php echo (int)$totalCancelados; ?></p>
        </div>

        <div class="tarjeta">
            <div class="icono">👥</div>
            <h3>Clientes registrados</h3>
            <p><?php echo (int)$totalClientes; ?></p>
        </div>

        <div class="tarjeta">
            <div class="icono">💳</div>
            <h3>Pagos recibidos en el período</h3>
            <p>Bs <?php echo number_format($totalPagos, 2); ?></p>
        </div>

        <div class="tarjeta">
            <div class="icono">⏳</div>
            <h3>Saldos pendientes de los pedidos del período</h3>
            <p>Bs <?php echo number_format($totalSaldos, 2); ?></p>
        </div>

        <div class="tarjeta">
            <div class="icono">📅</div>
            <h3>Reservas del período</h3>
            <p><?php echo (int)$totalReservas; ?></p>
        </div>

    </div>

    <!-- PRODUCTOS MÁS VENDIDOS -->

    <div class="seccion">

        <h2>🏆 Productos más vendidos</h2>

        <div class="tabla-contenedor">

            <table>
                <thead>
                    <tr>
                        <th>N.º</th>
                        <th>Producto</th>
                        <th>Unidades vendidas</th>
                        <th>Total vendido</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($productosVendidos) > 0): ?>

                    <?php foreach ($productosVendidos as $i => $producto): ?>

                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo escapar($producto["nombre"]); ?></td>
                            <td><?php echo (int)$producto["unidades"]; ?></td>
                            <td>Bs <?php echo number_format($producto["total"], 2); ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="sin-datos">
                            No hay ventas de productos en este período.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

    <!-- MEJORES CLIENTES -->

    <div class="seccion">

        <h2>👑 Mejores clientes</h2>

        <div class="tabla-contenedor">

            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Carnet</th>
                        <th>Pedidos</th>
                        <th>Total comprado</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($mejoresClientes) > 0): ?>

                    <?php foreach ($mejoresClientes as $cliente): ?>

                        <tr>
                            <td>
                                <?php echo escapar($cliente["nombre"] . " " . $cliente["apellido"]); ?>
                            </td>

                            <td><?php echo escapar($cliente["ci"]); ?></td>

                            <td><?php echo (int)$cliente["pedidos"]; ?></td>

                            <td>
                                Bs <?php echo number_format($cliente["total_comprado"], 2); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="sin-datos">
                            Todavía no hay compras registradas en este período.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

    <!-- PEDIDOS POR ESTADO -->

    <div class="seccion">

        <h2>📦 Pedidos por estado</h2>

        <div class="tabla-contenedor">

            <table>
                <thead>
                    <tr>
                        <th>Estado</th>
                        <th>Cantidad de pedidos</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($pedidosEstado) > 0): ?>

                    <?php foreach ($pedidosEstado as $estado): ?>

                        <tr>
                            <td><?php echo escapar(ucfirst($estado["estado"])); ?></td>
                            <td><?php echo (int)$estado["cantidad"]; ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="2" class="sin-datos">
                            No hay pedidos registrados en este período.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

    <!-- BOTONES -->

    <div class="botones no-imprimir">

        <button onclick="window.print()" class="boton">
            🖨 Imprimir / Guardar PDF
        </button>

        <a href="panel.php" class="boton boton-secundario">
            Volver al panel
        </a>

    </div>

</div>

<script>
function mostrarFiltro() {

    const tipo = document.getElementById("tipo").value;

    document.getElementById("filtroDia").style.display =
        tipo === "dia" ? "block" : "none";

    document.getElementById("filtroMes").style.display =
        tipo === "mes" ? "block" : "none";

    document.getElementById("filtroAnio").style.display =
        tipo === "anio" ? "block" : "none";
}

mostrarFiltro();
</script>

</body>
</html>