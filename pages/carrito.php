<?php
session_start();

include("../includes/conexion.php");

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

/* CONSERVAR POSICION DEL CARRITO */
$ancla = "#carrito-contenido";

/* AGREGAR PRODUCTO */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["agregar_id"])) {

    $id = (int)$_POST["agregar_id"];

    $consulta = $conn->prepare(
        "SELECT stock FROM productos WHERE id = ? AND estado = 'activo'"
    );

    $consulta->bind_param("i", $id);
    $consulta->execute();

    $resultado = $consulta->get_result();

    if ($producto = $resultado->fetch_assoc()) {

        $cantidad_actual = $_SESSION['carrito'][$id] ?? 0;

        if ($cantidad_actual < $producto['stock']) {
            $_SESSION['carrito'][$id] = $cantidad_actual + 1;
        }
    }

    header("Location: carrito.php" . $ancla);
    exit;
}

/* ELIMINAR PRODUCTO */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["eliminar_id"])) {

    $id = (int)$_POST["eliminar_id"];

    unset($_SESSION['carrito'][$id]);

    header("Location: carrito.php" . $ancla);
    exit;
}

/* ACTUALIZAR CANTIDADES */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["actualizar"])) {

    foreach ($_POST["cantidades"] ?? [] as $id => $cantidad) {

        $id = (int)$id;
        $cantidad = (int)$cantidad;

        $consulta = $conn->prepare(
            "SELECT stock FROM productos WHERE id = ?"
        );

        $consulta->bind_param("i", $id);
        $consulta->execute();

        $resultado = $consulta->get_result();

        if ($producto = $resultado->fetch_assoc()) {

            if ($cantidad <= 0) {
                unset($_SESSION['carrito'][$id]);
            } else {
                $_SESSION['carrito'][$id] = min($cantidad, (int)$producto['stock']);
            }
        }
    }

    header("Location: carrito.php" . $ancla);
    exit;
}

/* VACIAR CARRITO */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["vaciar"])) {

    $_SESSION['carrito'] = [];

    header("Location: carrito.php" . $ancla);
    exit;
}

$titulo = "Carrito | Joyas Dayanna";

include("../includes/header.php");
?>

<style>
html {
    background: #0b0b0b !important;
    scroll-behavior: auto;
}

body {
    background: #0b0b0b !important;
    color: white !important;
}

body > * {
    background-color: #0b0b0b;
}

.carrito-pagina {
    background: #0b0b0b !important;
    max-width: 1150px;
    margin: 30px auto;
    padding: 20px;
    color: white;
    font-family: Arial, sans-serif;
    scroll-margin-top: 20px;
}

header, footer, nav {
    background-color: #0b0b0b !important;
    color: white !important;
}

a {
    color: gold;
}

.carrito-portada {
    background: linear-gradient(135deg, #111, #292116, #111);
    border: 1px solid #b89545;
    border-radius: 18px;
    text-align: center;
    padding: 35px 20px;
    margin-bottom: 35px;
}

.carrito-portada img {
    width: 100%;
    max-width: 320px;
    height: auto;
    object-fit: contain;
    border: 2px solid gold;
    border-radius: 12px;
    margin-bottom: 20px;
}

.carrito-portada h1 {
    color: gold;
    letter-spacing: 2px;
}

.carrito-portada p {
    color: #ddd;
}

.carrito-menu {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

.carrito-menu a {
    text-decoration: none;
    color: gold;
    padding: 12px 22px;
    border: 1px solid gold;
    border-radius: 25px;
}

.carrito-menu a:hover {
    background: gold;
    color: black;
}

.carrito-titulo {
    text-align: center;
    color: gold;
    margin-bottom: 30px;
    font-size: 28px;
}

.carrito-item {
    display: flex;
    align-items: center;
    gap: 25px;
    background: #171717;
    border: 1px solid #403421;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.carrito-item img {
    width: 220px;
    height: 220px;
    object-fit: contain;
    background: #101010;
    border-radius: 12px;
    border: 1px solid #332a1a;
}

.carrito-detalle {
    flex: 1;
    min-width: 220px;
}

.carrito-detalle h3 {
    color: gold;
    font-size: 22px;
}

.carrito-detalle p {
    color: #ddd;
    margin: 10px 0;
}

.carrito-detalle label {
    color: gold;
    display: block;
    margin-top: 15px;
}

.carrito-detalle input {
    padding: 10px;
    width: 100px;
    max-width: 100%;
    background: #333;
    color: white;
    border: 1px solid gold;
    border-radius: 8px;
    margin-top: 8px;
}

.carrito-subtotal {
    color: gold !important;
    font-size: 18px;
    font-weight: bold;
}

.btn-carrito {
    display: inline-block;
    text-decoration: none;
    text-align: center;
    padding: 13px 22px;
    background: linear-gradient(135deg, #d4af37, #f3df8a);
    color: black;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    margin: 8px 0;
}

.btn-carrito:hover {
    background: gold;
}

.btn-eliminar {
    background: #3b1717;
    color: #ffb6b6;
    border: 1px solid #a33;
    border-radius: 8px;
    padding: 12px 18px;
    cursor: pointer;
}

.btn-eliminar:hover {
    background: #722222;
}

.btn-actualizar {
    background: #222;
    color: gold;
    border: 1px solid gold;
    border-radius: 8px;
    padding: 12px 18px;
    cursor: pointer;
    margin-bottom: 20px;
}

.carrito-resumen {
    background: linear-gradient(135deg, #171717, #252016);
    border: 1px solid gold;
    border-radius: 15px;
    padding: 25px;
    margin-top: 30px;
}

.carrito-resumen h2,
.carrito-resumen h3 {
    color: gold;
}

.carrito-resumen p {
    color: #ddd;
}

.carrito-resumen h3 {
    font-size: 26px;
}

.btn-vaciar {
    background: #3b1717;
    color: #ffb6b6;
    border: 1px solid #a33;
    border-radius: 8px;
    padding: 12px 18px;
    cursor: pointer;
    margin-bottom: 15px;
}

.carrito-vacio {
    background: #171717;
    border: 1px solid gold;
    border-radius: 15px;
    text-align: center;
    padding: 40px 20px;
}

.carrito-vacio h2 {
    color: gold;
}

.carrito-vacio p {
    color: #ddd;
}

.carrito-pie {
    text-align: center;
    color: gold;
    padding: 30px 10px;
    margin-top: 35px;
    border-top: 1px solid #403421;
}

@media(max-width:650px) {

    .carrito-item {
        flex-direction: column;
        text-align: center;
    }

    .carrito-item img {
        width: 100%;
        max-width: 300px;
    }

    .carrito-detalle {
        width: 100%;
    }

    .carrito-titulo {
        font-size: 23px;
    }

    .carrito-portada h1 {
        font-size: 25px;
    }

    .carrito-pagina {
        padding: 12px;
    }
}
</style>

<section class="carrito-pagina" id="carrito-contenido">

    <div class="carrito-portada">

        <img src="../assets/img/joyas.jpg"
             alt="Joyas Dayanna">

        <h1>JOYAS DAYANNA</h1>

        <p>Diseño exclusivo en oro 18 Kltes</p>

        <p>Tu elegancia comienza con una joya especial.</p>

    </div>

    <nav class="carrito-menu">

        <a href="catalogo.php">Seguir comprando</a>

        <a href="login_cliente.php">Mi cuenta</a>

    </nav>

    <h1 class="carrito-titulo">🛒 Mi carrito de compras</h1>

    <?php if (empty($_SESSION['carrito'])): ?>

        <div class="carrito-vacio">

            <h2>Tu carrito está vacío</h2>

            <p>Descubre nuestra colección de joyas exclusivas.</p>

            <a href="catalogo.php" class="btn-carrito">
                Explorar joyas 💎
            </a>

        </div>

    <?php else: ?>

        <?php
        $total = 0;
        $total_gramos = 0;
        ?>

        <form method="POST" action="carrito.php#carrito-contenido">

            <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>

                <?php
                $id = (int)$id;
                $cantidad = (int)$cantidad;

                $consulta = $conn->prepare(
                    "SELECT * FROM productos WHERE id = ?"
                );

                $consulta->bind_param("i", $id);
                $consulta->execute();

                $resultado = $consulta->get_result();
                $producto = $resultado->fetch_assoc();
                ?>

                <?php if ($producto): ?>

                    <?php
                    $subtotal = $producto['precio'] * $cantidad;
                    $peso_total_producto = $producto['gramos'] * $cantidad;

                    $total += $subtotal;
                    $total_gramos += $peso_total_producto;

                    /* CORREGIR RUTA DE IMAGEN */
                    $imagen = trim($producto['imagen'] ?? '');

                    if ($imagen !== '') {

                        if (filter_var($imagen, FILTER_VALIDATE_URL)) {
                            $imagenFinal = $imagen;
                        } else {
                            $imagenFinal = "../" . ltrim($imagen, "/");
                        }

                    } else {
                        $imagenFinal = "../assets/img/joyas.jpg";
                    }
                    ?>

                    <div class="carrito-item">

                        <img
                            src="<?= htmlspecialchars($imagenFinal, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                            onerror="this.onerror=null;this.src='../assets/img/joyas.jpg';"
                        >

                        <div class="carrito-detalle">

                            <h3>
                                <?= htmlspecialchars($producto['nombre']) ?>
                            </h3>

                            <p>
                                Precio unitario:
                                Bs <?= number_format($producto['precio'], 2) ?>
                            </p>

                            <p>
                                Gramaje unitario:
                                <?= number_format($producto['gramos'], 2) ?> g
                            </p>

                            <p>
                                Stock disponible:
                                <?= (int)$producto['stock'] ?>
                            </p>

                            <label>Cantidad:</label>

                            <input
                                type="number"
                                name="cantidades[<?= $id ?>]"
                                value="<?= $cantidad ?>"
                                min="1"
                                max="<?= (int)$producto['stock'] ?>"
                            >

                            <p>
                                Peso total:
                                <?= number_format($peso_total_producto, 2) ?> g
                            </p>

                            <p class="carrito-subtotal">
                                Subtotal:
                                Bs <?= number_format($subtotal, 2) ?>
                            </p>

                        </div>

                        <button
                            type="submit"
                            class="btn-eliminar"
                            name="eliminar_id"
                            value="<?= $id ?>"
                            formnovalidate
                        >
                            🗑 Eliminar
                        </button>

                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

            <button type="submit"
                    name="actualizar"
                    value="1"
                    class="btn-actualizar">
                Actualizar cantidades
            </button>

        </form>

        <div class="carrito-resumen">

            <h2>Resumen de compra</h2>

            <p>
                Peso total:
                <?= number_format($total_gramos, 2) ?> g
            </p>

            <h3>
                Total: Bs <?= number_format($total, 2) ?>
            </h3>

            <form method="POST" action="carrito.php#carrito-contenido">

                <button type="submit"
                        name="vaciar"
                        value="1"
                        class="btn-vaciar">
                    Vaciar carrito
                </button>

            </form>

            <p>
                <a href="catalogo.php" class="btn-carrito">
                    Seguir comprando
                </a>
            </p>

            <p>
                <a href="finalizar_compra.php" class="btn-carrito">
                    Finalizar compra 💎
                </a>
            </p>

        </div>

    <?php endif; ?>

    <div class="carrito-pie">

        <h3>Joyas Dayanna</h3>

        <p>Diseño exclusivo en oro 18 Kltes</p>

        <p>Elegancia, calidad y distinción en cada pieza.</p>

    </div>

</section>
<script>
(function () {
    const clave = "posicionCarrito";

    // Recuperar la posición guardada
    window.addEventListener("load", function () {
        const posicion = sessionStorage.getItem(clave);

        if (posicion !== null) {
            window.scrollTo(0, parseInt(posicion, 10));
            sessionStorage.removeItem(clave);
        }
    });

    // Guardar posición antes de enviar formularios
    document.querySelectorAll("form").forEach(function (formulario) {
        formulario.addEventListener("submit", function () {
            sessionStorage.setItem(clave, window.scrollY);
        });
    });
})();
</script>
<?php
include("../includes/footer.php");
$conn->close();
?>