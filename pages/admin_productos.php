<?php
session_start();
include("../includes/conexion.php");

// Seguridad del administrador
if (
    !isset($_SESSION["admin_id"]) ||
    ($_SESSION["admin_rol"] ?? "") !== "admin"
) {
    header("Location: login_admin.php");
    exit;
}

$mensaje = "";
$tipo_mensaje = "";

// Token de seguridad
if (empty($_SESSION["token_admin"])) {
    $_SESSION["token_admin"] = bin2hex(random_bytes(32));
}

// AGREGAR PRODUCTO
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["token"]) ||
        !hash_equals($_SESSION["token_admin"], $_POST["token"])
    ) {
        die("Solicitud no válida. Recarga la página.");
    }

    // Guardar producto nuevo
    if (isset($_POST["agregar"])) {

        $nombre = trim($_POST["nombre"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");
        $precio = (float)($_POST["precio"] ?? 0);
        $gramos = (float)($_POST["gramos"] ?? 0);
        $stock = (int)($_POST["stock"] ?? 0);
        $imagen = trim($_POST["imagen"] ?? "");

        if ($nombre === "" || $precio <= 0 || $gramos < 0 || $stock < 0) {
            $mensaje = "Revisa los datos del producto.";
            $tipo_mensaje = "error";
        } else {

            $consulta = $conn->prepare(
                "INSERT INTO productos
                (nombre, descripcion, precio, gramos, stock, imagen, estado)
                VALUES (?, ?, ?, ?, ?, ?, 'activo')"
            );

            $consulta->bind_param(
                "ssddis",
                $nombre,
                $descripcion,
                $precio,
                $gramos,
                $stock,
                $imagen
            );

            if ($consulta->execute()) {
                $mensaje = "Producto agregado correctamente.";
                $tipo_mensaje = "ok";
            } else {
                $mensaje = "No se pudo agregar el producto.";
                $tipo_mensaje = "error";
            }

            $consulta->close();
        }
    }

    // ACTUALIZAR PRODUCTO
    if (isset($_POST["actualizar"])) {

        $id = (int)$_POST["id"];
        $nombre = trim($_POST["nombre"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");
        $precio = (float)($_POST["precio"] ?? 0);
        $gramos = (float)($_POST["gramos"] ?? 0);
        $stock = (int)($_POST["stock"] ?? 0);
        $imagen = trim($_POST["imagen"] ?? "");

        if ($id <= 0 || $nombre === "" || $precio <= 0 ||
            $gramos < 0 || $stock < 0) {

            $mensaje = "Datos incorrectos.";
            $tipo_mensaje = "error";

        } else {

            $consulta = $conn->prepare(
                "UPDATE productos
                 SET nombre=?, descripcion=?, precio=?,
                     gramos=?, stock=?, imagen=?
                 WHERE id=?"
            );

            $consulta->bind_param(
                "ssddisi",
                $nombre,
                $descripcion,
                $precio,
                $gramos,
                $stock,
                $imagen,
                $id
            );

            if ($consulta->execute()) {
                $mensaje = "Producto actualizado correctamente.";
                $tipo_mensaje = "ok";
            } else {
                $mensaje = "No se pudo actualizar el producto.";
                $tipo_mensaje = "error";
            }

            $consulta->close();
        }
    }

    // ELIMINAR PRODUCTO
    if (isset($_POST["eliminar"])) {

        $id = (int)$_POST["id"];

        // En lugar de borrar definitivamente, lo desactivamos.
        $consulta = $conn->prepare(
            "UPDATE productos SET estado='inactivo' WHERE id=?"
        );

        $consulta->bind_param("i", $id);

        if ($consulta->execute() && $consulta->affected_rows >= 0) {
            $mensaje = "Producto retirado del catálogo.";
            $tipo_mensaje = "ok";
        } else {
            $mensaje = "No se pudo retirar el producto.";
            $tipo_mensaje = "error";
        }

        $consulta->close();
    }
}

// LISTAR PRODUCTOS
$resultado = $conn->query(
    "SELECT * FROM productos ORDER BY id DESC"
);

function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Productos | DAYANNA</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #111;
    color: white;
    font-family: Arial, sans-serif;
}

header {
    background: #202020;
    padding: 20px;
    border-bottom: 2px solid #d4af37;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

header h1 {
    color: #d4af37;
    margin: 0;
}

header a {
    color: #d4af37;
    text-decoration: none;
}

.contenedor {
    max-width: 1200px;
    margin: auto;
    padding: 25px;
}

h2 {
    color: #d4af37;
}

.formulario {
    background: #202020;
    padding: 25px;
    border: 1px solid #a88725;
    border-radius: 10px;
    margin-bottom: 30px;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0 15px;
    border: 1px solid #777;
    border-radius: 5px;
}

label {
    color: #ddd;
}

button {
    background: #d4af37;
    color: #111;
    padding: 11px 18px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #f1d36b;
}

.tabla {
    overflow-x: auto;
    background: #202020;
    padding: 15px;
    border-radius: 10px;
}

table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

td, th {
    padding: 12px;
    border-bottom: 1px solid #444;
    text-align: left;
    vertical-align: top;
}

th {
    color: #d4af37;
}

td input, td textarea {
    min-width: 100px;
    margin: 3px 0;
}

td textarea {
    min-height: 65px;
}

.producto-imagen {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 6px;
}

.mensaje {
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 6px;
}

.ok {
    background: #174d2c;
}

.error {
    background: #641f1f;
}

.inactivo {
    color: #ff7777;
}
</style>
</head>

<body>

<header>
    <h1>DAYANNA 💎</h1>
    <a href="panel_admin.php">← Volver al panel</a>
</header>

<main class="contenedor">

    <h2>Gestión de productos</h2>

    <p>Administra las joyas de tu tienda.</p>

    <?php if ($mensaje !== ""): ?>
        <div class="mensaje <?php echo h($tipo_mensaje); ?>">
            <?php echo h($mensaje); ?>
        </div>
    <?php endif; ?>

    <section class="formulario">

        <h2>Agregar nueva joya</h2>

        <form method="POST">

            <input type="hidden" name="token"
                   value="<?php echo h($_SESSION["token_admin"]); ?>">

            <label>Nombre de la joya:</label>
            <input type="text" name="nombre" required>

            <label>Descripción:</label>
            <textarea name="descripcion"></textarea>

            <label>Precio en Bs:</label>
            <input type="number" name="precio"
                   min="0.01" step="0.01" required>

            <label>Gramaje en gramos:</label>
            <input type="number" name="gramos"
                   min="0" step="0.01" required>

            <label>Stock disponible:</label>
            <input type="number" name="stock"
                   min="0" step="1" required>

            <label>Dirección de imagen (URL):</label>
            <input type="url" name="imagen"
                   placeholder="https://ejemplo.com/joya.jpg">

            <button type="submit" name="agregar">
                + Agregar producto
            </button>

        </form>

    </section>

    <h2>Productos registrados</h2>

    <div class="tabla">

        <table>

            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Gramaje</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($resultado && $resultado->num_rows > 0): ?>

                <?php while ($p = $resultado->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?php if (!empty($p["imagen"])): ?>
                                <img class="producto-imagen"
                                     src="<?php echo h($p["imagen"]); ?>"
                                     alt="Joya">
                            <?php else: ?>
                                Sin imagen
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php echo h($p["nombre"]); ?>
                        </td>

                        <td>
                            Bs <?php echo number_format((float)$p["precio"], 2); ?>
                        </td>

                        <td>
                            <?php echo number_format((float)$p["gramos"], 2); ?> g
                        </td>

                        <td>
                            <?php echo (int)$p["stock"]; ?>
                        </td>

                        <td>
                            <?php echo h($p["estado"]); ?>
                        </td>

                        <td>

                            <?php if ($p["estado"] === "activo"): ?>

                                <details>
                                    <summary>Editar</summary>

                                    <form method="POST">

                                        <input type="hidden" name="token"
                                               value="<?php echo h($_SESSION["token_admin"]); ?>">

                                        <input type="hidden" name="id"
                                               value="<?php echo (int)$p["id"]; ?>">

                                        <label>Nombre:</label>
                                        <input type="text" name="nombre"
                                               value="<?php echo h($p["nombre"]); ?>"
                                               required>

                                        <label>Descripción:</label>
                                        <textarea name="descripcion"><?php
                                            echo h($p["descripcion"]);
                                        ?></textarea>

                                        <label>Precio:</label>
                                        <input type="number" name="precio"
                                               step="0.01" min="0.01"
                                               value="<?php echo h($p["precio"]); ?>"
                                               required>

                                        <label>Gramaje:</label>
                                        <input type="number" name="gramos"
                                               step="0.01" min="0"
                                               value="<?php echo h($p["gramos"]); ?>"
                                               required>

                                        <label>Stock:</label>
                                        <input type="number" name="stock"
                                               min="0"
                                               value="<?php echo (int)$p["stock"]; ?>"
                                               required>

                                        <label>Imagen URL:</label>
                                        <input type="url" name="imagen"
                                               value="<?php echo h($p["imagen"]); ?>">

                                        <button type="submit" name="actualizar">
                                            Guardar cambios
                                        </button>

                                    </form>

                                </details>

                                <form method="POST"
                                      onsubmit="return confirm('¿Retirar esta joya del catálogo?');">

                                    <input type="hidden" name="token"
                                           value="<?php echo h($_SESSION["token_admin"]); ?>">

                                    <input type="hidden" name="id"
                                           value="<?php echo (int)$p["id"]; ?>">

                                    <button type="submit" name="eliminar">
                                        Retirar
                                    </button>

                                </form>

                            <?php else: ?>

                                <span class="inactivo">Producto retirado</span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No hay productos registrados.</td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

</body>
</html>

<?php
$conn->close();
?>