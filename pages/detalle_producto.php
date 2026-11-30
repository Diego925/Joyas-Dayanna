<?php
session_start();

include("../includes/conexion.php");

// Obtener ID del producto
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id <= 0) {
    header("Location: catalogo.php");
    exit;
}

// Consultar producto
$sql = "SELECT * FROM productos
        WHERE id = ? AND estado = 'activo'
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    header("Location: catalogo.php");
    exit;
}

$producto = $resultado->fetch_assoc();

// Preparar imagen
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

include("../includes/header.php");
?>

<style>

html, body {
    background: #0b0b0b !important;
    color: white !important;
}

.detalle-dayanna {
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
    padding: 35px 15px;
}

.detalle-contenido {
    max-width: 1100px;
    margin: auto;
}

.detalle-tarjeta {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 35px;
    background: #191919;
    border: 1px solid #665322;
    border-radius: 18px;
    padding: 25px;
}

.detalle-imagen {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0b0b0b;
    border-radius: 15px;
    min-height: 350px;
}

.detalle-imagen img {
    width: 100%;
    max-height: 450px;
    object-fit: contain;
}

.detalle-informacion {
    padding: 20px;
}

.detalle-informacion .marca {
    color: gold;
    letter-spacing: 3px;
    font-size: 13px;
}

.detalle-informacion h1 {
    color: gold;
    font-size: 32px;
}

.detalle-informacion .precio {
    color: gold;
    font-size: 30px;
    font-weight: bold;
}

.detalle-informacion p {
    color: #ddd;
    line-height: 1.8;
}

.detalle-datos {
    background: #252525;
    border-radius: 10px;
    padding: 15px;
    margin: 20px 0;
}

.detalle-datos p {
    margin: 10px 0;
}

.btn-detalle {
    display: block;
    width: 100%;
    box-sizing: border-box;
    padding: 15px;
    text-align: center;
    background: linear-gradient(135deg, #d4af37, #f3df8a);
    color: black;
    border: none;
    border-radius: 9px;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
    text-decoration: none;
    margin-top: 15px;
}

.btn-detalle:hover {
    background: gold;
}

.btn-volver {
    display: inline-block;
    color: gold;
    text-decoration: none;
    border: 1px solid gold;
    padding: 12px 22px;
    border-radius: 25px;
    margin-bottom: 25px;
}

@media(max-width:700px) {

    .detalle-tarjeta {
        grid-template-columns: 1fr;
    }

    .detalle-informacion h1 {
        font-size: 26px;
    }

    .detalle-imagen {
        min-height: 250px;
    }

}

</style>

<section class="detalle-dayanna">

    <div class="detalle-contenido">

        <a href="catalogo.php" class="btn-volver">
            ← Volver al catálogo
        </a>

        <div class="detalle-tarjeta">

            <div class="detalle-imagen">

                <img
                    src="<?= htmlspecialchars($imagenFinal) ?>"
                    alt="<?= htmlspecialchars($producto['nombre']) ?>"
                    onerror="this.onerror=null;this.src='../assets/img/joyas.jpg';"
                >

            </div>

            <div class="detalle-informacion">

                <span class="marca">
                    JOYAS DAYANNA
                </span>

                <h1>
                    <?= htmlspecialchars($producto["nombre"]) ?>
                </h1>

                <p class="precio">
                    Bs <?= number_format((float)$producto["precio"], 2) ?>
                </p>

                <p>
                    <?= htmlspecialchars($producto["descripcion"] ?? "") ?>
                </p>

                <div class="detalle-datos">

                    <p>
                        <strong>Peso:</strong>
                        <?= number_format((float)$producto["gramos"], 2) ?> g
                    </p>

                    <p>
                        <strong>Disponibles:</strong>
                        <?= (int)$producto["stock"] ?>
                    </p>

                </div>

                <?php if ((int)$producto["stock"] > 0): ?>

                    <form action="carrito.php" method="POST">

                        <input
                            type="hidden"
                            name="agregar_id"
                            value="<?= (int)$producto["id"] ?>"
                        >

                        <button type="submit" class="btn-detalle">
                            AÑADIR AL CARRITO 🛒
                        </button>

                    </form>

                <?php else: ?>

                    <p style="color:#ff7777;">
                        Producto agotado
                    </p>

                <?php endif; ?>

                <a href="favoritos.php" class="btn-detalle">
                    ♡ VOLVER A MIS FAVORITOS
                </a>

            </div>

        </div>

    </div>

</section>

<?php
include("../includes/footer.php");
$stmt->close();
$conn->close();
?>