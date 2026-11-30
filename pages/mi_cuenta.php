<?php
session_start();

if (!isset($_SESSION["cliente_id"])) {
    header("Location: login_cliente.php");
    exit;
}

include("../includes/conexion.php");

$cliente_id = $_SESSION["cliente_id"];

$sql = "SELECT c.nombre, c.apellido, c.telefono, c.ci, c.direccion,
               u.usuario, u.correo
        FROM clientes c
        INNER JOIN usuarios u ON c.usuario_id = u.id
        WHERE c.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$resultado = $stmt->get_result();
$cliente = $resultado->fetch_assoc();

$titulo = "Mi cuenta";
include("../includes/header.php");
?>

<style>
body {
    background: #0b0b0b;
    color: white;
}

.cuenta {
    max-width: 850px;
    margin: 50px auto;
    padding: 30px;
    background: #151515;
    border: 1px solid gold;
    border-radius: 15px;
}

.cuenta h1 {
    color: gold;
    text-align: center;
}

.cuenta p {
    font-size: 17px;
    padding: 10px;
    border-bottom: 1px solid #333;
}

.cuenta strong {
    color: gold;
}

.cuenta-menu {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
}

.cuenta-menu a {
    background: gold;
    color: black;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: bold;
}

.cuenta-menu a:hover {
    background: white;
}

.cerrar {
    background: #a00000 !important;
    color: white !important;
}
</style>

<div class="cuenta">

    <h1>Mi cuenta</h1>

    <?php if ($cliente) { ?>

        <p><strong>Nombre:</strong>
        <?php echo htmlspecialchars($cliente["nombre"]); ?></p>

        <p><strong>Apellido:</strong>
        <?php echo htmlspecialchars($cliente["apellido"]); ?></p>

        <p><strong>Usuario:</strong>
        <?php echo htmlspecialchars($cliente["usuario"]); ?></p>

        <p><strong>Correo:</strong>
        <?php echo htmlspecialchars($cliente["correo"]); ?></p>

        <p><strong>Teléfono:</strong>
        <?php echo htmlspecialchars($cliente["telefono"] ?? "No registrado"); ?></p>

        <p><strong>C.I.:</strong>
        <?php echo htmlspecialchars($cliente["ci"] ?? "No registrado"); ?></p>

        <p><strong>Dirección:</strong>
        <?php echo htmlspecialchars($cliente["direccion"] ?? "No registrada"); ?></p>

    <?php } else { ?>

        <p>No se encontraron los datos de tu cuenta.</p>

    <?php } ?>

    <div class="cuenta-menu">

        <a href="catalogo.php">Ver colección</a>

        <a href="carrito.php">Mi carrito</a>

        <a href="favoritos.php">Mis favoritos</a>

        <a href="reservas.php">Mis reservas</a>

        <a href="pedidos.php">Mis pedidos</a>

        <a href="logout_cliente.php" class="cerrar">Cerrar sesión</a>

    </div>

</div>

<?php
include("../includes/footer.php");
$stmt->close();
$conn->close();
?>