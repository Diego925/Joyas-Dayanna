<?php
session_start();

include("../includes/conexion.php");
include("../includes/header.php");

$sql = "SELECT * FROM productos
        WHERE estado = 'activo' AND categoria_id = 4
        ORDER BY id DESC";

$resultado = $conn->query($sql);
?>

<style>
html, body {
    background: #0b0b0b !important;
    color: white !important;
}

.pagina-aretes {
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
    padding: 25px 15px;
}

.contenido-aretes {
    max-width: 1250px;
    margin: auto;
}

.portada-aretes {
    background: linear-gradient(145deg, #0b0b0b, #241b0d, #0b0b0b);
    border: 1px solid #b89545;
    border-radius: 20px;
    padding: 40px 20px;
    text-align: center;
    margin-bottom: 35px;
}

.portada-aretes img {
    width: 100%;
    max-width: 330px;
    border: 2px solid gold;
    border-radius: 14px;
    margin-bottom: 20px;
}

.portada-aretes h1 {
    color: gold;
    font-size: 38px;
    letter-spacing: 3px;
}

.portada-aretes p {
    color: #ddd;
    line-height: 1.8;
}

.portada-aretes .lema {
    color: gold;
    letter-spacing: 3px;
    font-size: 13px;
}

.menu-aretes {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
    margin: 30px 0;
}

.menu-aretes a {
    color: gold !important;
    text-decoration: none;
    border: 1px solid gold;
    padding: 12px 22px;
    border-radius: 30px;
}

.menu-aretes a:hover {
    background: gold;
    color: black !important;
}

.titulo-aretes {
    text-align: center;
    padding: 25px 10px;
}

.titulo-aretes span {
    color: gold;
    letter-spacing: 3px;
    font-size: 13px;
}

.titulo-aretes h2 {
    color: white;
    font-size: 34px;
}

.titulo-aretes p {
    color: #bbb;
}

.grid-aretes {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.tarjeta-arete {
    background: linear-gradient(180deg, #191919, #101010);
    border: 1px solid #3b3324;
    border-radius: 18px;
    padding: 18px;
    text-align: center;
    transition: 0.3s;
    overflow: hidden;
}

.tarjeta-arete:hover {
    transform: translateY(-6px);
    border-color: gold;
    box-shadow: 0 0 22px rgba(212,175,55,0.12);
}

.tarjeta-arete img {
    width: 100%;
    height: 270px;
    object-fit: contain;
    background: #0b0b0b;
    border-radius: 12px;
    padding: 8px;
}

.tarjeta-arete h3 {
    color: gold;
    font-size: 21px;
    margin-top: 18px;
}

.descripcion-arete {
    color: #ccc;
    min-height: 50px;
    line-height: 1.6;
}

.precio-arete {
    color: gold;
    font-size: 25px;
    font-weight: bold;
    margin: 15px 0;
}

.datos-arete {
    background: #202020;
    padding: 12px;
    border-radius: 10px;
    margin: 15px 0;
}

.datos-arete p {
    color: #ddd;
    margin: 8px 0;
}

.btn-arete {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #d4af37, #f3df8a);
    color: black;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
}

.btn-arete:hover {
    background: gold;
    transform: scale(1.02);
}

.agotado-arete {
    color: #ff7777;
    font-weight: bold;
    padding: 12px;
}

.pie-aretes {
    text-align: center;
    border-top: 1px solid #3b3324;
    margin-top: 50px;
    padding: 35px 10px;
    color: gold;
}

.pie-aretes p {
    color: #ccc;
}

@media(max-width:600px) {
    .portada-aretes h1 {
        font-size: 28px;
    }

    .portada-aretes {
        padding: 30px 15px;
    }

    .tarjeta-arete img {
        height: 230px;
    }

    .titulo-aretes h2 {
        font-size: 27px;
    }
}
</style>

<section class="pagina-aretes">
<div class="contenido-aretes">

    <div class="portada-aretes">
        <img src="../assets/img/joyas.jpg" alt="Joyas Dayanna">
        <p class="lema">DISEÑO EXCLUSIVO EN ORO 18 KLTES</p>
        <h1>JOYAS DAYANNA</h1>
        <p><strong>El lujo que deja huella.</strong></p>
        <p>Descubre nuestros aretes exclusivos, diseñados para resaltar tu elegancia.</p>
    </div>

    <nav class="menu-aretes">
        <a href="../index.php">⌂ Inicio</a>
        <a href="catalogo.php">Todas las joyas</a>
        <a href="carrito.php">🛒 Mi carrito</a>
        <a href="login_cliente.php">Mi cuenta</a>
        <a href="registro.php">Crear cuenta</a>
        <a href="favoritos.php">♡ Favoritos</a>
    </nav>

    <div class="titulo-aretes">
        <span>COLECCIÓN EXCLUSIVA</span>
        <h2>Nuestros Aretes</h2>
        <p>Encuentra los aretes ideales para cada ocasión.</p>
    </div>

    <div class="grid-aretes">

        <?php if ($resultado && $resultado->num_rows > 0): ?>

        <?php while ($producto = $resultado->fetch_assoc()): ?>

        <?php
        $rutaImagen = trim($producto['imagen'] ?? '');

        if ($rutaImagen !== '') {
            if (filter_var($rutaImagen, FILTER_VALIDATE_URL)) {
                $imagenFinal = $rutaImagen;
            } else {
                $imagenFinal = "../" . ltrim($rutaImagen, "/");
            }
        } else {
            $imagenFinal = "../assets/img/joyas.jpg";
        }
        ?>

        <article class="tarjeta-arete">

            <img src="<?= htmlspecialchars($imagenFinal) ?>"
                 alt="<?= htmlspecialchars($producto['nombre']) ?>"
                 onerror="this.onerror=null;this.src='../assets/img/joyas.jpg';">

            <h3><?= htmlspecialchars($producto['nombre']) ?></h3>

            <p class="descripcion-arete">
                <?= htmlspecialchars($producto['descripcion'] ?? '') ?>
            </p>

            <p class="precio-arete">
                Bs <?= number_format((float)$producto['precio'], 2) ?>
            </p>

            <div class="datos-arete">
                <p><strong>Peso:</strong>
                    <?= number_format((float)$producto['gramos'], 2) ?> g
                </p>

                <p><strong>Disponibles:</strong>
                    <?= (int)$producto['stock'] ?>
                </p>
            </div>

            <?php if ((int)$producto['stock'] > 0): ?>

            <form action="carrito.php" method="POST">
                <input type="hidden" name="agregar_id"
                       value="<?= (int)$producto['id'] ?>">

                <button type="submit" class="btn-arete">
                    Añadir al carrito 🛒
                </button>
            </form>

            <?php else: ?>

            <p class="agotado-arete">Producto agotado</p>

            <?php endif; ?>

        </article>

        <?php endwhile; ?>

        <?php else: ?>

        <p>No hay aretes disponibles por el momento.</p>

        <?php endif; ?>

    </div>

    <div class="pie-aretes">
        <h3>Joyas Dayanna</h3>
        <p>Diseño exclusivo en oro 18 Kltes</p>
        <p>Elegancia, calidad y distinción en cada pieza.</p>
    </div>

</div>
</section>

<?php
include("../includes/footer.php");
$conn->close();
?>
