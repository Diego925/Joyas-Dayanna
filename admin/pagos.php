<?php
session_start();

include("../includes/conexion.php");

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../pages/login_admin.php");
    exit;
}

// Aprobar o rechazar pago
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"])) {

    $pagoId = (int)($_POST["pago_id"] ?? 0);
    $accion = $_POST["accion"];

    if ($pagoId > 0 && ($accion === "aprobar" || $accion === "rechazar")) {

        $nuevoEstado = ($accion === "aprobar") ? "aprobado" : "rechazado";

        $consulta = $conn->prepare(
            "UPDATE pagos SET estado = ? WHERE id = ?"
        );

        $consulta->bind_param("si", $nuevoEstado, $pagoId);
        $consulta->execute();
        $consulta->close();
    }

    header("Location: pagos.php");
    exit;
}

// Consultar pagos
$sql = "SELECT
            pagos.id,
            pagos.pedido_id,
            pagos.metodo_pago,
            pagos.monto,
            pagos.monto_total,
            pagos.saldo_pendiente,
            pagos.comprobante,
            pagos.estado,
            pagos.fecha_pago,
            clientes.nombre,
            clientes.apellido,
            clientes.ci,
            clientes.telefono
        FROM pagos
        INNER JOIN pedidos
            ON pagos.pedido_id = pedidos.id
        INNER JOIN clientes
            ON pedidos.cliente_id = clientes.id
        ORDER BY pagos.id DESC";

$resultado = $conn->query($sql);

include("../includes/header.php");
?>

<style>
body {
    background:#0b0b0b !important;
    color:white !important;
}

.admin-pagos {
    max-width:1200px;
    margin:40px auto;
    padding:20px;
}

.admin-pagos h1 {
    color:gold;
    text-align:center;
    margin-bottom:30px;
}

.tabla-pagos {
    width:100%;
    border-collapse:collapse;
    background:#151515;
}

.tabla-pagos th,
.tabla-pagos td {
    padding:12px;
    border:1px solid #444;
    text-align:center;
}

.tabla-pagos th {
    background:#222;
    color:gold;
}

.estado {
    padding:6px 10px;
    border-radius:6px;
    font-weight:bold;
}

.pendiente {
    color:#f0c419;
}

.aprobado {
    color:#4ade80;
}

.rechazado {
    color:#ff7070;
}

.btn-aprobar {
    background:#198754;
    color:white;
    border:0;
    padding:9px;
    border-radius:6px;
    cursor:pointer;
}

.btn-rechazar {
    background:#b02a37;
    color:white;
    border:0;
    padding:9px;
    border-radius:6px;
    cursor:pointer;
}

.comprobante {
    color:gold;
}

@media(max-width:850px) {
    .tabla-pagos {
        font-size:12px;
    }

    .tabla-pagos th,
    .tabla-pagos td {
        padding:7px;
    }
}
</style>

<div class="admin-pagos">

<h1>Administración de pagos</h1>

<?php if ($resultado && $resultado->num_rows > 0): ?>

<div style="overflow-x:auto;">

<table class="tabla-pagos">

<thead>
<tr>
    <th>ID pago</th>
    <th>Pedido</th>
    <th>Cliente</th>
    <th>CI</th>
    <th>Teléfono</th>
    <th>Monto pagado</th>
    <th>Total pedido</th>
    <th>Saldo</th>
    <th>Comprobante</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>
</thead>

<tbody>

<?php while ($pago = $resultado->fetch_assoc()): ?>

<tr>

    <td><?php echo (int)$pago["id"]; ?></td>

    <td>
        #<?php echo (int)$pago["pedido_id"]; ?>
    </td>

    <td>
        <?php echo htmlspecialchars(
            $pago["nombre"] . " " . $pago["apellido"]
        ); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($pago["ci"]); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($pago["telefono"]); ?>
    </td>

    <td>
        Bs <?php echo number_format((float)$pago["monto"], 2); ?>
    </td>

    <td>
        Bs <?php echo number_format((float)$pago["monto_total"], 2); ?>
    </td>

    <td>
        Bs <?php echo number_format((float)$pago["saldo_pendiente"], 2); ?>
    </td>

    <td>

        <?php if (!empty($pago["comprobante"])): ?>

            <a class="comprobante"
               href="../assets/comprobantes/<?php echo rawurlencode($pago["comprobante"]); ?>"
               target="_blank">
                Ver comprobante
            </a>

        <?php else: ?>

            Sin comprobante

        <?php endif; ?>

    </td>

    <td>

        <span class="estado <?php echo htmlspecialchars($pago["estado"]); ?>">
            <?php echo htmlspecialchars($pago["estado"]); ?>
        </span>

    </td>

    <td>

        <?php if ($pago["estado"] === "pendiente"): ?>

            <form method="POST" style="margin-bottom:8px;">

                <input type="hidden"
                       name="pago_id"
                       value="<?php echo (int)$pago["id"]; ?>">

                <button class="btn-aprobar"
                        name="accion"
                        value="aprobar">
                    Aprobar
                </button>

            </form>

            <form method="POST">

                <input type="hidden"
                       name="pago_id"
                       value="<?php echo (int)$pago["id"]; ?>">

                <button class="btn-rechazar"
                        name="accion"
                        value="rechazar">
                    Rechazar
                </button>

            </form>

        <?php else: ?>

            Revisado

        <?php endif; ?>

    </td>

</tr>

<?php endwhile; ?>

</tbody>
</table>
</div>

<?php else: ?>

<p style="text-align:center;">
    No hay pagos registrados todavía.
</p>

<?php endif; ?>

</div>

<?php
include("../includes/footer.php");
$conn->close();
?>