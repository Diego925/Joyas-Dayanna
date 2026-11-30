<?php
session_start();

include("../includes/conexion.php");

if (!isset($_SESSION["admin_id"])) {
    header("Location: login_admin.php");
    exit;
}

$titulo = "Revisión de pagos | Joyas Dayanna";

$sql = "SELECT
            p.id AS pago_id,
            p.pedido_id,
            p.metodo_pago,
            p.monto,
            p.saldo_pendiente,
            p.comprobante,
            p.estado AS estado_pago,
            p.fecha_pago,
            pe.total,
            c.nombre,
            c.apellido,
            c.telefono,
            c.ci
        FROM pagos p
        INNER JOIN pedidos pe ON p.pedido_id = pe.id
        INNER JOIN clientes c ON pe.cliente_id = c.id
        ORDER BY p.id DESC";

$resultado = $conn->query($sql);

include("../includes/header.php");
?>

<style>
body {
    background:#0b0b0b !important;
    color:white !important;
}

.contenedor-pagos {
    max-width:1200px;
    margin:40px auto;
    padding:20px;
}

.titulo-pagos {
    text-align:center;
    color:gold;
    margin-bottom:30px;
}

.tarjeta-pago {
    background:#151515;
    border:1px solid gold;
    border-radius:15px;
    padding:25px;
    margin-bottom:25px;
}

.tarjeta-pago h2 {
    color:gold;
}

.dato-pago {
    margin:10px 0;
}

.comprobante {
    max-width:300px;
    width:100%;
    display:block;
    margin-top:15px;
    border-radius:10px;
    background:white;
    padding:5px;
}

.estado {
    color:#ffcc00;
    font-weight:bold;
}

.sin-pagos {
    text-align:center;
    padding:30px;
    background:#151515;
    border:1px solid gold;
    border-radius:12px;
}

@media(max-width:700px) {
    .tarjeta-pago {
        padding:15px;
    }
}
</style>

<section class="contenedor-pagos">

<h1 class="titulo-pagos">Revisión de pagos</h1>

<?php if ($resultado && $resultado->num_rows > 0): ?>

    <?php while ($p = $resultado->fetch_assoc()): ?>

        <div class="tarjeta-pago">

            <h2>Pedido N.º <?php echo (int)$p["pedido_id"]; ?></h2>

            <div class="dato-pago">
                <strong>Cliente:</strong>
                <?php echo htmlspecialchars($p["nombre"] . " " . $p["apellido"]); ?>
            </div>

            <div class="dato-pago">
                <strong>CI:</strong>
                <?php echo htmlspecialchars($p["ci"]); ?>
            </div>

            <div class="dato-pago">
                <strong>Teléfono:</strong>
                <?php echo htmlspecialchars($p["telefono"]); ?>
            </div>

            <div class="dato-pago">
                <strong>Total del pedido:</strong>
                Bs <?php echo number_format($p["total"], 2); ?>
            </div>

            <div class="dato-pago">
                <strong>Pagado declarado:</strong>
                Bs <?php echo number_format($p["monto"], 2); ?>
            </div>

            <div class="dato-pago">
                <strong>Saldo pendiente:</strong>
                Bs <?php echo number_format($p["saldo_pendiente"], 2); ?>
            </div>

            <div class="dato-pago">
                <strong>Método:</strong>
                <?php echo htmlspecialchars($p["metodo_pago"]); ?>
            </div>

            <div class="dato-pago">
                <strong>Estado del pago:</strong>
                <span class="estado">
                    <?php echo htmlspecialchars($p["estado_pago"]); ?>
                </span>
            </div>

            <div class="dato-pago">
                <strong>Fecha:</strong>
                <?php echo htmlspecialchars($p["fecha_pago"]); ?>
            </div>

            <?php if (!empty($p["comprobante"])): ?>

                <h3 style="color:gold;">Comprobante enviado</h3>

                <a href="../assets/comprobantes/<?php echo rawurlencode($p["comprobante"]); ?>"
                   target="_blank">

                    <img
                        src="../assets/comprobantes/<?php echo rawurlencode($p["comprobante"]); ?>"
                        alt="Comprobante de pago"
                        class="comprobante">

                </a>

            <?php else: ?>

                <p>No se adjuntó comprobante.</p>

            <?php endif; ?>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="sin-pagos">
        <h2>No hay pagos registrados todavía.</h2>
    </div>

<?php endif; ?>

</section>

<?php
include("../includes/footer.php");
$conn->close();
?>