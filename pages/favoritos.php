<?php
session_start();
include("../includes/conexion.php");

// Verificar inicio de sesión
if (!isset($_SESSION["cliente_id"])) {
    header("Location: login_cliente.php");
    exit;
}

$cliente_id = (int)$_SESSION["cliente_id"];

// Consultar favoritos
$sql = "SELECT f.id AS favorito_id, p.*
        FROM favoritos f
        INNER JOIN productos p ON f.producto_id = p.id
        WHERE f.cliente_id = ?
        AND p.estado = 'activo'
        ORDER BY f.fecha DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mis Favoritos - Joyas Dayanna</title>

<style>

body {
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
}

h1 {
    text-align: center;
    color: gold;
    margin: 30px 0;
}

.contenedor-favoritos {
    max-width: 1200px;
    margin: auto;
}

.grid-favoritos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.producto {
    background: #191919;
    border: 1px solid #665322;
    padding: 18px;
    border-radius: 15px;
    text-align: center;
    transition: 0.3s;
}

.producto:hover {
    border-color: gold;
    transform: translateY(-5px);
}

.producto img {
    width: 100%;
    height: 250px;
    object-fit: contain;
    background: #0b0b0b;
    border-radius: 10px;
}

.producto h2 {
    color: gold;
    font-size: 21px;
}

.producto p {
    color: #ddd;
    line-height: 1.6;
}

.precio {
    color: gold !important;
    font-size: 23px;
    font-weight: bold;
}

.enlace-producto {
    display: block;
    color: inherit;
    text-decoration: none;
}

.btn-detalle {
    display: block;
    background: linear-gradient(135deg, #d4af37, #f3df8a);
    color: black;
    padding: 13px;
    border-radius: 8px;
    font-weight: bold;
    text-decoration: none;
    margin-top: 15px;
}

.btn-detalle:hover {
    background: gold;
}

.volver {
    text-align: center;
    margin: 40px 0;
}

.volver a {
    color: gold;
    text-decoration: none;
    border: 1px solid gold;
    padding: 12px 25px;
    border-radius: 25px;
}

.vacio {
    text-align: center;
    color: #ccc;
    padding: 40px;
}

</style>
</head>

<body>

<div class="contenedor-favoritos">

    <h1>♡ Mis Favoritos</h1>

    <?php if ($resultado->num_rows > 0): ?>

        <div class="grid-favoritos">

            <?php while ($producto = $resultado->fetch_assoc()): ?>

                <?php

                $rutaImagen = trim($producto["imagen"] ?? "");

                if ($rutaImagen != "") {

                    if (filter_var($rutaImagen, FILTER_VALIDATE_URL)) {
                        $imagenFinal = $rutaImagen;
                    } else {
                        $imagenFinal = "../" . ltrim($rutaImagen, "/");
                    }

                } else {
                    $imagenFinal = "../assets/img/joyas.jpg";
                }

                $idProducto = (int)$producto["id"];

                ?>

                <div class="producto">

                    <a class="enlace-producto"
                       href="detalle_producto.php?id=<?= $idProducto ?>">

                        <img
                            src="<?= htmlspecialchars($imagenFinal) ?>"
                            alt="<?= htmlspecialchars($producto["nombre"]) ?>"
                            onerror="this.onerror=null;this.src='../assets/img/joyas.jpg';"
                        >

                        <h2>
                            <?= htmlspecialchars($producto["nombre"]) ?>
                        </h2>

                    </a>

                    <p class="precio">
                        Bs <?= number_format((float)$producto["precio"], 2) ?>
                    </p>

                    <p>
                        Gramaje:
                        <?= number_format((float)$producto["gramos"], 2) ?> g
                    </p>

                    <p>
                        <?= htmlspecialchars($producto["descripcion"] ?? "") ?>
                    </p>

                    <a class="btn-detalle"
                       href="detalle_producto.php?id=<?= $idProducto ?>">
                        VER JOYA
                    </a>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <div class="vacio">
            <h2>Todavía no tienes productos favoritos.</h2>
            <p>Explora nuestro catálogo y guarda tus joyas preferidas.</p>
        </div>

    <?php endif; ?>

    <div class="volver">
        <a href="catalogo.php">← Volver al catálogo</a>
    </div>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>