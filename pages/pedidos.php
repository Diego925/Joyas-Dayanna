<?php
session_start();

if (!isset($_SESSION["cliente_id"])) {
    header("Location: login_cliente.php");
    exit;
}

include("../includes/conexion.php");

$cliente_id = $_SESSION["cliente_id"];

$titulo = "Mis pedidos | Joyas Dayanna";

$sql = "SELECT id, fecha_pedido, total, estado
        FROM pedidos
        WHERE cliente_id = ?
        ORDER BY fecha_pedido DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cliente_id);
$stmt->execute();

$resultado = $stmt->get_result();

include("../includes/header.php");
?>

<style>
body {
    background: #0b0b0b !important;
    color: white !important;
}

.pedidos-pagina {
    max-width: 1050px;
    margin: 40px auto;
    padding: 25px;
    font-family: Arial, sans-serif;
}

.pedidos-pagina h1 {
    color: gold;
    text-align: center;
    margin-bottom: 30px;
}

.pedido-card {
    background: #171717;
    border: 1px solid #b89545;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 20px;
}

.pedido-card h3 {
    color: gold;
}

.pedido-card p {
    color: #ddd;
    margin: 12px 0;
}

.pedido-total {
    color: gold !important;
    font-size: 21px;
    font-weight: bold;
}

.pedido-estado {
    color: #f3df8a !important;
    font-weight: bold;
}

.sin-pedidos {
    text-align: center;
    background: #171717;
    padding: 35px;
    border: 1px solid gold;
    border-radius: 14px;
}

.sin-pedidos h2 {
    color: gold;
}

.btn-volver {
    display: inline-block;
    background: linear-gradient(135deg, #d4af37, #f3df8a);
    color: black;
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 8px;
    font-weight: bold;
    margin-top: 20px;
}

</style>

<div class="pedidos-pagina">

    <h1>Mis pedidos</h1>

    <?php if ($resultado->num_rows > 0): ?>

        <?php while ($pedido = $resultado->fetch_assoc()): ?>

            <div class="pedido-card">

                <h3>
                    Pedido #<?= (int)$pedido["id"] ?>
                </h3>

                <p>
                    <strong>Fecha:</strong>
                    <?= date("d/m/Y H:i", strtotime($pedido["fecha_pedido"])) ?>
                </p>

                <p class="pedido-total">
                    Total: Bs <?= number_format($pedido["total"], 2) ?>
                </p>

                <p class="pedido-estado">
                    Estado: <?= htmlspecialchars($pedido["estado"]) ?>
                </p>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="sin-pedidos">

            <h2>Aún no tienes pedidos</h2>

            <p>
                Cuando realices una compra, aparecerá aquí.
            </p>

            <a href="catalogo.php" class="btn-volver">
                Ver colección
            </a>

        </div>

    <?php endif; ?>

    <center>
        <a href="mi_cuenta.php" class="btn-volver">
            Volver a mi cuenta
        </a>
    </center>

</div>

<?php
$stmt->close();
$conn->close();

include("../includes/footer.php");
?>