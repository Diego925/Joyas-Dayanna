<?php
session_start();

include("../includes/conexion.php");

/* =====================================
   CATEGORIAS
===================================== */

$nombresCategorias = [
    1 => "Anillos",
    2 => "Manillas",
    3 => "Aretes",
    4 => "Dijes",
    5 => "Pochis",
    6 => "Pines",
    7 => "Cadenas",
    8 => "Anillos de promoción"
];

$categoria_id = isset($_GET["categoria_id"])
    ? (int)$_GET["categoria_id"]
    : 0;

/* =====================================
   AGREGAR O QUITAR DE FAVORITOS
===================================== */

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["favorito_id"])) {

    $producto_id = (int)$_POST["favorito_id"];

    if (!isset($_SESSION["cliente_id"])) {
        header("Location: login_cliente.php");
        exit;
    }

    $cliente_id = (int)$_SESSION["cliente_id"];

    $verificar = $conn->prepare(
        "SELECT id FROM productos WHERE id = ? AND estado = 'activo'"
    );

    $verificar->bind_param("i", $producto_id);
    $verificar->execute();

    $productoExiste = $verificar->get_result();

    if ($productoExiste->num_rows > 0) {

        $consulta = $conn->prepare(
            "SELECT id FROM favoritos
             WHERE cliente_id = ? AND producto_id = ?
             LIMIT 1"
        );

        $consulta->bind_param("ii", $cliente_id, $producto_id);
        $consulta->execute();

        $existe = $consulta->get_result();

        if ($existe->num_rows > 0) {

            $eliminar = $conn->prepare(
                "DELETE FROM favoritos
                 WHERE cliente_id = ? AND producto_id = ?
                 LIMIT 1"
            );

            $eliminar->bind_param("ii", $cliente_id, $producto_id);
            $eliminar->execute();

        } else {

            $agregar = $conn->prepare(
                "INSERT INTO favoritos (cliente_id, producto_id)
                 VALUES (?, ?)"
            );

            $agregar->bind_param("ii", $cliente_id, $producto_id);
            $agregar->execute();
        }
    }

    $destino = "catalogo.php";

    if ($categoria_id > 0) {
        $destino .= "?categoria_id=" . $categoria_id;
    }

    header("Location: " . $destino . "#productos");
    exit;
}

/* =====================================
   CONSULTAR PRODUCTOS
===================================== */

if ($categoria_id > 0) {

    $sql = "SELECT * FROM productos
            WHERE estado = 'activo'
            AND categoria_id = ?
            ORDER BY id DESC";

    $stmtProductos = $conn->prepare($sql);
    $stmtProductos->bind_param("i", $categoria_id);
    $stmtProductos->execute();

    $resultado = $stmtProductos->get_result();

} else {

    $sql = "SELECT * FROM productos
            WHERE estado = 'activo'
            ORDER BY id DESC";

    $resultado = $conn->query($sql);
}

/* =====================================
   CONSULTAR FAVORITOS
===================================== */

$favoritos = [];

if (isset($_SESSION["cliente_id"])) {

    $cliente_id = (int)$_SESSION["cliente_id"];

    $consultaFavoritos = $conn->prepare(
        "SELECT producto_id FROM favoritos
         WHERE cliente_id = ?"
    );

    $consultaFavoritos->bind_param("i", $cliente_id);
    $consultaFavoritos->execute();

    $resultadoFavoritos = $consultaFavoritos->get_result();

    while ($fila = $resultadoFavoritos->fetch_assoc()) {
        $favoritos[(int)$fila["producto_id"]] = true;
    }
}

include("../includes/header.php");
?>

<style>

html, body {
    background: #0b0b0b !important;
    color: white !important;
}

.catalogo-dayanna {
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
    padding: 25px 15px;
}

.catalogo-contenido {
    max-width: 1250px;
    margin: auto;
}

.portada-catalogo {
    background: linear-gradient(145deg, #0b0b0b, #241b0d, #0b0b0b);
    border: 1px solid #b89545;
    border-radius: 20px;
    padding: 45px 20px;
    text-align: center;
    margin-bottom: 35px;
    box-shadow: 0 0 25px rgba(212,175,55,0.08);
}

.portada-catalogo img {
    width: 100%;
    max-width: 330px;
    height: auto;
    border: 2px solid gold;
    border-radius: 14px;
    margin-bottom: 25px;
}

.portada-catalogo .lema {
    color: gold;
    letter-spacing: 3px;
    font-size: 13px;
}

.portada-catalogo h1 {
    color: gold;
    font-size: 40px;
    letter-spacing: 3px;
}

.portada-catalogo p {
    color: #ddd;
    line-height: 1.8;
}

.menu-tienda-dayanna {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
    margin: 30px 0;
}

.menu-tienda-dayanna a {
    color: gold !important;
    text-decoration: none;
    border: 1px solid gold;
    padding: 12px 22px;
    border-radius: 30px;
    transition: 0.3s;
}

.menu-tienda-dayanna a:hover {
    background: gold;
    color: black !important;
}

/* CATEGORIAS */

.menu-categorias {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin: 30px 0;
}

.menu-categorias a {
    color: gold;
    border: 1px solid #b89545;
    border-radius: 25px;
    padding: 11px 18px;
    text-decoration: none;
    transition: 0.3s;
    font-size: 14px;
}

.menu-categorias a:hover,
.menu-categorias a.categoria-activa {
    background: gold;
    color: black;
}

/* TITULO */

.titulo-coleccion {
    text-align: center;
    padding: 25px 10px;
}

.titulo-coleccion span {
    color: gold;
    letter-spacing: 3px;
    font-size: 13px;
}

.titulo-coleccion h2 {
    color: white;
    font-size: 34px;
}

.titulo-coleccion p {
    color: #bbb;
}

/* PRODUCTOS */

.grid-joyas {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
    scroll-margin-top: 20px;
}

.tarjeta-joya {
    position: relative;
    background: linear-gradient(180deg, #191919, #101010);
    border: 1px solid #3b3324;
    border-radius: 18px;
    padding: 18px;
    text-align: center;
    transition: 0.3s ease;
    overflow: hidden;
}

.tarjeta-joya:hover {
    transform: translateY(-6px);
    border-color: gold;
    box-shadow: 0 0 22px rgba(212,175,55,0.12);
}

.tarjeta-joya img {
    width: 100%;
    height: 270px;
    object-fit: contain;
    background: #0b0b0b;
    border-radius: 12px;
    padding: 8px;
}

.tarjeta-joya h3 {
    color: gold;
    font-size: 21px;
    margin-top: 18px;
}

.tarjeta-joya .descripcion-joya {
    color: #ccc;
    min-height: 50px;
    line-height: 1.6;
}

.tarjeta-joya .precio-joya {
    color: gold;
    font-size: 25px;
    font-weight: bold;
    margin: 15px 0;
}

.datos-joya {
    background: #202020;
    padding: 12px;
    border-radius: 10px;
    margin: 15px 0;
}

.datos-joya p {
    color: #ddd;
    margin: 8px 0;
}

.btn-comprar-joya {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #d4af37, #f3df8a);
    color: black;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-comprar-joya:hover {
    background: gold;
    transform: scale(1.02);
}

/* FAVORITOS */

.form-favorito {
    text-align: right;
    margin-bottom: 5px;
}

.btn-favorito {
    background: #292929;
    border: 1px solid #b89545;
    color: gold;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    font-size: 25px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-favorito:hover {
    transform: scale(1.12);
    background: #403421;
}

.btn-favorito.activo {
    color: #ff4b65;
    border-color: #ff4b65;
}

.estado-agotado {
    color: #ff7777;
    font-weight: bold;
    padding: 12px;
}

/* PIE */

.pie-catalogo-dayanna {
    text-align: center;
    border-top: 1px solid #3b3324;
    margin-top: 50px;
    padding: 35px 10px;
    color: gold;
}

.pie-catalogo-dayanna p {
    color: #ccc;
}

@media(max-width:600px) {

    .portada-catalogo h1 {
        font-size: 28px;
    }

    .portada-catalogo {
        padding: 30px 15px;
    }

    .tarjeta-joya img {
        height: 230px;
    }

    .titulo-coleccion h2 {
        font-size: 27px;
    }
}

</style>

<section class="catalogo-dayanna">

    <div class="catalogo-contenido">

        <div class="portada-catalogo">

            <img src="../assets/img/joyas.jpg"
                 alt="Joyas Dayanna">

            <p class="lema">
                DISEÑO EXCLUSIVO EN ORO 18 KLTES
            </p>

            <h1>JOYAS DAYANNA</h1>

            <p><strong>El lujo que deja huella.</strong></p>

            <p>
                Descubre piezas únicas que realzan tu belleza,
                elegancia y estilo.
            </p>

        </div>

        <nav class="menu-tienda-dayanna">

            <a href="../index.php">⌂ Inicio</a>
            <a href="carrito.php">🛒 Mi carrito</a>
            <a href="login_cliente.php">Mi cuenta</a>
            <a href="registro.php">Crear cuenta</a>
            <a href="favoritos.php">♡ Favoritos</a>

        </nav>

        <!-- CATEGORIAS -->

        <div class="menu-categorias">

            <a href="catalogo.php#productos"
               class="<?= $categoria_id == 0 ? 'categoria-activa' : '' ?>">
                Todas
            </a>

            <?php foreach ($nombresCategorias as $id => $nombre): ?>

                <a href="catalogo.php?categoria_id=<?= $id ?>#productos"
                   class="<?= $categoria_id == $id ? 'categoria-activa' : '' ?>">
                    <?= htmlspecialchars($nombre) ?>
                </a>

            <?php endforeach; ?>

        </div>

        <!-- TITULO -->

        <div class="titulo-coleccion">

            <span>COLECCIÓN EXCLUSIVA</span>

            <h2>
                <?= $categoria_id > 0
                    ? htmlspecialchars($nombresCategorias[$categoria_id] ?? "Categoría")
                    : "Nuestras joyas" ?>
            </h2>

            <p>
                <?= $categoria_id > 0
                    ? "Descubre nuestra colección de " . htmlspecialchars($nombresCategorias[$categoria_id] ?? "joyas") . "."
                    : "Encuentra esa joya especial que estás buscando." ?>
            </p>

        </div>

        <!-- PRODUCTOS -->

        <div class="grid-joyas" id="productos">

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

                    $productoId = (int)$producto['id'];
                    $esFavorito = isset($favoritos[$productoId]);
                    ?>

                    <article class="tarjeta-joya">

                        <!-- FAVORITOS -->

                        <form action="catalogo.php<?= $categoria_id > 0 ? '?categoria_id=' . $categoria_id : '' ?>#productos"
                              method="POST"
                              class="form-favorito">

                            <input type="hidden"
                                   name="favorito_id"
                                   value="<?= $productoId ?>">

                            <button type="submit"
                                    class="btn-favorito <?= $esFavorito ? 'activo' : '' ?>"
                                    title="<?= $esFavorito ? 'Quitar de favoritos' : 'Agregar a favoritos' ?>">
                                <?= $esFavorito ? '♥' : '♡' ?>
                            </button>

                        </form>

                        <!-- IMAGEN -->

                        <img
                            src="<?= htmlspecialchars($imagenFinal) ?>"
                            alt="<?= htmlspecialchars($producto['nombre']) ?>"
                            onerror="this.onerror=null;this.src='../assets/img/joyas.jpg';"
                        >

                        <h3>
                            <?= htmlspecialchars($producto['nombre']) ?>
                        </h3>

                        <p class="descripcion-joya">
                            <?= htmlspecialchars($producto['descripcion'] ?? '') ?>
                        </p>

                        <p class="precio-joya">
                            Bs <?= number_format($producto['precio'], 2) ?>
                        </p>

                        <div class="datos-joya">

                            <p>
                                <strong>Peso:</strong>
                                <?= number_format((float)$producto['gramos'], 2) ?> g
                            </p>

                            <p>
                                <strong>Disponibles:</strong>
                                <?= (int)$producto['stock'] ?>
                            </p>

                        </div>

                        <?php if ((int)$producto['stock'] > 0): ?>

                            <form action="carrito.php" method="POST">

                                <input type="hidden"
                                       name="agregar_id"
                                       value="<?= $productoId ?>">

                                <button type="submit"
                                        class="btn-comprar-joya">
                                    Añadir al carrito 🛒
                                </button>

                            </form>

                        <?php else: ?>

                            <p class="estado-agotado">
                                Producto agotado
                            </p>

                        <?php endif; ?>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p style="text-align:center; color:#ccc; grid-column:1/-1;">
                    No hay productos disponibles en esta categoría por el momento.
                </p>

            <?php endif; ?>

        </div>

        <div class="pie-catalogo-dayanna">

            <h3>Joyas Dayanna</h3>

            <p>Diseño exclusivo en oro 18 Kltes</p>

            <p>
                Elegancia, calidad y distinción en cada pieza.
            </p>

        </div>

    </div>

</section>

<?php
include("../includes/footer.php");
$conn->close();
?>