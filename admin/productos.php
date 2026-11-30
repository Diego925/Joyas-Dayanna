<?php
session_start();

include("../includes/conexion.php");

// Verificar administrador
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../pages/login_admin.php");
    exit;
}

$carpeta = "../assets/img/productos/";

if (!is_dir($carpeta)) {
    mkdir($carpeta, 0777, true);
}

$mensaje = "";

// PROTEGER TEXTOS
function limpiar($dato) {
    return htmlspecialchars($dato ?? "", ENT_QUOTES, "UTF-8");
}

// CARGAR CATEGORÍAS
$categorias = $conn->query("SELECT * FROM categorias ORDER BY nombre ASC");

// SUBIR IMAGEN
function subirImagen($campo, $carpeta) {

    if (!isset($_FILES[$campo]) ||
        $_FILES[$campo]["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$campo]["error"] !== UPLOAD_ERR_OK) {
        return null;
    }

    if ($_FILES[$campo]["size"] > 5 * 1024 * 1024) {
        return null;
    }

    $tipo = mime_content_type($_FILES[$campo]["tmp_name"]);

    $permitidos = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($permitidos[$tipo])) {
        return null;
    }

    $nombreArchivo = bin2hex(random_bytes(12)) . "." . $permitidos[$tipo];

    if (move_uploaded_file(
        $_FILES[$campo]["tmp_name"],
        $carpeta . $nombreArchivo
    )) {
        return "assets/img/productos/" . $nombreArchivo;
    }

    return null;
}

// GUARDAR PRODUCTO
if (isset($_POST["guardar"])) {

    $id = intval($_POST["id"] ?? 0);
    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $precio = floatval($_POST["precio"] ?? 0);
    $gramos = floatval($_POST["gramos"] ?? 0);
    $stock = intval($_POST["stock"] ?? 0);
    $categoria_id = intval($_POST["categoria_id"] ?? 0);
    $estado = $_POST["estado"] ?? "activo";

    if (!in_array($estado, ["activo", "inactivo"], true)) {
        $estado = "activo";
    }

    $imagen = subirImagen("imagen_camara", $carpeta);

    if (!$imagen) {
        $imagen = subirImagen("imagen_galeria", $carpeta);
    }

    if ($nombre === "" || $precio < 0 ||
        $gramos < 0 || $stock < 0 || $categoria_id <= 0) {

        $mensaje = "Revisa los datos del producto y su categoría.";

    } else {

        if ($id > 0) {

            if ($imagen) {

                $stmt = $conn->prepare(
                    "UPDATE productos
                    SET nombre=?, descripcion=?, precio=?,
                    gramos=?, stock=?, imagen=?, estado=?,
                    categoria_id=?
                    WHERE id=?"
                );

                $stmt->bind_param(
                    "ssddissii",
                    $nombre,
                    $descripcion,
                    $precio,
                    $gramos,
                    $stock,
                    $imagen,
                    $estado,
                    $categoria_id,
                    $id
                );

            } else {

                $stmt = $conn->prepare(
                    "UPDATE productos
                    SET nombre=?, descripcion=?, precio=?,
                    gramos=?, stock=?, estado=?, categoria_id=?
                    WHERE id=?"
                );

                $stmt->bind_param(
                    "ssddisii",
                    $nombre,
                    $descripcion,
                    $precio,
                    $gramos,
                    $stock,
                    $estado,
                    $categoria_id,
                    $id
                );
            }

            $stmt->execute();
            $stmt->close();

            header("Location: productos.php?mensaje=actualizado");
            exit;

        } else {

            $imagen = $imagen ?? "";

            $stmt = $conn->prepare(
                "INSERT INTO productos
                (nombre, descripcion, precio, gramos, stock,
                imagen, estado, categoria_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssddissi",
                $nombre,
                $descripcion,
                $precio,
                $gramos,
                $stock,
                $imagen,
                $estado,
                $categoria_id
            );

            $stmt->execute();
            $stmt->close();

            header("Location: productos.php?mensaje=registrado");
            exit;
        }
    }
}

// ACTIVAR O DESACTIVAR
if (isset($_GET["cambiar_estado"])) {

    $id = intval($_GET["cambiar_estado"]);

    $stmt = $conn->prepare(
        "UPDATE productos
        SET estado = IF(estado='activo','inactivo','activo')
        WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: productos.php");
    exit;
}

// ELIMINAR: SOLO DESACTIVA
if (isset($_GET["eliminar"])) {

    $id = intval($_GET["eliminar"]);

    $stmt = $conn->prepare(
        "UPDATE productos SET estado='inactivo' WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: productos.php");
    exit;
}

// BUSCAR PRODUCTOS
$busqueda = trim($_GET["buscar"] ?? "");

if ($busqueda !== "") {

    $buscar = "%" . $busqueda . "%";

    $stmt = $conn->prepare(
        "SELECT p.*, c.nombre AS categoria_nombre
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        WHERE p.nombre LIKE ?
        ORDER BY p.id DESC"
    );

    $stmt->bind_param("s", $buscar);
    $stmt->execute();

    $resultado = $stmt->get_result();

} else {

    $resultado = $conn->query(
        "SELECT p.*, c.nombre AS categoria_nombre
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        ORDER BY p.id DESC"
    );
}

// PRODUCTO PARA EDITAR
$editar = null;

if (isset($_GET["editar"])) {

    $idEditar = intval($_GET["editar"]);

    $stmtEditar = $conn->prepare(
        "SELECT * FROM productos WHERE id=?"
    );

    $stmtEditar->bind_param("i", $idEditar);
    $stmtEditar->execute();

    $editar = $stmtEditar->get_result()->fetch_assoc();
    $stmtEditar->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Administrar productos | Joyas Dayanna</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 20px;
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
}

.contenedor {
    max-width: 1200px;
    margin: auto;
}

h1, h2 {
    color: #d4af37;
}

a {
    text-decoration: none;
}

.boton {
    display: inline-block;
    padding: 10px 15px;
    border-radius: 6px;
    background: #d4af37;
    color: #000;
    font-weight: bold;
    border: none;
    cursor: pointer;
    margin: 3px;
}

.boton:hover {
    background: #f0d77a;
}

.rojo {
    background: #a93226;
    color: white;
}

.verde {
    background: #218838;
    color: white;
}

.gris {
    background: #555;
    color: white;
}

.formulario, .tabla-contenedor {
    background: #171717;
    border: 1px solid #806b30;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
}

input, textarea, select {
    width: 100%;
    padding: 11px;
    margin: 7px 0 15px;
    background: #252525;
    color: white;
    border: 1px solid #806b30;
    border-radius: 5px;
}

label {
    color: #d4af37;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

th, td {
    border-bottom: 1px solid #444;
    padding: 12px;
    text-align: center;
}

th {
    color: #d4af37;
}

.producto-img {
    width: 75px;
    height: 75px;
    object-fit: cover;
    border-radius: 7px;
}

.activo {
    color: #4ade80;
    font-weight: bold;
}

.inactivo {
    color: #ff7777;
    font-weight: bold;
}

.tabla-scroll {
    overflow-x: auto;
}

.mensaje {
    color: #d4af37;
    padding: 10px;
}

@media(max-width:600px) {

    body {
        padding: 10px;
    }

    .formulario, .tabla-contenedor {
        padding: 12px;
    }
}

</style>
</head>

<body>

<div class="contenedor">

<h1>JOYAS DAYANNA</h1>
<p>Administración de productos</p>

<a href="panel.php" class="boton gris">Volver al panel</a>

<?php if (isset($_GET["mensaje"])): ?>

<p class="mensaje">
<?php
if ($_GET["mensaje"] === "registrado") {
    echo "Producto registrado correctamente.";
} elseif ($_GET["mensaje"] === "actualizado") {
    echo "Producto actualizado correctamente.";
}
?>
</p>

<?php endif; ?>

<?php if ($mensaje !== ""): ?>
<p class="mensaje"><?= limpiar($mensaje) ?></p>
<?php endif; ?>

<h2>
<?= $editar ? "Editar producto" : "Registrar nuevo producto" ?>
</h2>

<div class="formulario">

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id"
value="<?= limpiar($editar["id"] ?? "") ?>">

<label>Nombre del producto</label>

<input type="text" name="nombre" required
value="<?= limpiar($editar["nombre"] ?? "") ?>">

<label>Descripción</label>

<textarea name="descripcion" rows="3"><?= limpiar($editar["descripcion"] ?? "") ?></textarea>

<label>Precio (Bs)</label>

<input type="number" name="precio" step="0.01" min="0" required
value="<?= limpiar($editar["precio"] ?? "") ?>">

<label>Gramos</label>

<input type="number" name="gramos" step="0.01" min="0"
value="<?= limpiar($editar["gramos"] ?? "") ?>">

<label>Stock</label>

<input type="number" name="stock" min="0" required
value="<?= limpiar($editar["stock"] ?? "1") ?>">

<label>Categoría</label>

<select name="categoria_id" required>

<option value="">Seleccionar categoría</option>

<?php if ($categorias): ?>
<?php while ($cat = $categorias->fetch_assoc()): ?>

<option value="<?= intval($cat["id"]) ?>"
<?= (intval($editar["categoria_id"] ?? 0) === intval($cat["id"])) ? "selected" : "" ?>>

<?= limpiar($cat["nombre"]) ?>

</option>

<?php endwhile; ?>
<?php endif; ?>

</select>

<label>Estado</label>

<select name="estado">

<option value="activo"
<?= (($editar["estado"] ?? "activo") === "activo") ? "selected" : "" ?>>
Activo
</option>

<option value="inactivo"
<?= (($editar["estado"] ?? "") === "inactivo") ? "selected" : "" ?>>
Inactivo
</option>

</select>

<label>Tomar fotografía con la cámara</label>

<input type="file" name="imagen_camara"
accept="image/*" capture="environment">

<label>Seleccionar fotografía de la galería</label>

<input type="file" name="imagen_galeria"
accept="image/*">

<?php if (!empty($editar["imagen"])): ?>

<p>Imagen actual:</p>

<img class="producto-img"
src="../<?= limpiar($editar["imagen"]) ?>"
alt="Imagen actual del producto">

<?php endif; ?>

<br><br>

<button type="submit" name="guardar" class="boton">
<?= $editar ? "Guardar cambios" : "Registrar producto" ?>
</button>

<?php if ($editar): ?>

<a href="productos.php" class="boton gris">Cancelar</a>

<?php endif; ?>

</form>

</div>

<h2>Productos registrados</h2>

<div class="formulario">

<form method="GET">

<input type="text" name="buscar"
placeholder="Buscar producto por nombre..."
value="<?= limpiar($busqueda) ?>">

<button class="boton" type="submit">Buscar</button>

<a href="productos.php" class="boton gris">Mostrar todos</a>

</form>

</div>

<div class="tabla-contenedor">

<div class="tabla-scroll">

<table>

<thead>

<tr>
<th>ID</th>
<th>Imagen</th>
<th>Nombre</th>
<th>Categoría</th>
<th>Precio</th>
<th>Gramos</th>
<th>Stock</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

</thead>

<tbody>

<?php if ($resultado && $resultado->num_rows > 0): ?>

<?php while ($p = $resultado->fetch_assoc()): ?>

<tr>

<td><?= intval($p["id"]) ?></td>

<td>

<?php if (!empty($p["imagen"])): ?>

<img class="producto-img"
src="../<?= limpiar($p["imagen"]) ?>"
alt="<?= limpiar($p["nombre"]) ?>">

<?php else: ?>

Sin imagen

<?php endif; ?>

</td>

<td><?= limpiar($p["nombre"]) ?></td>

<td><?= limpiar($p["categoria_nombre"] ?? "Sin categoría") ?></td>

<td>Bs <?= number_format((float)$p["precio"], 2) ?></td>

<td><?= limpiar($p["gramos"]) ?> g</td>

<td><?= intval($p["stock"]) ?></td>

<td>

<span class="<?= $p["estado"] === "activo" ? "activo" : "inactivo" ?>">

<?= limpiar($p["estado"]) ?>

</span>

</td>

<td>

<a class="boton"
href="productos.php?editar=<?= intval($p["id"]) ?>">
Editar
</a>

<a class="boton verde"
href="productos.php?cambiar_estado=<?= intval($p["id"]) ?>"
onclick="return confirm('¿Cambiar el estado de este producto?')">

<?= $p["estado"] === "activo" ? "Inactivar" : "Activar" ?>

</a>

<a class="boton rojo"
href="productos.php?eliminar=<?= intval($p["id"]) ?>"
onclick="return confirm('El producto se desactivará, no se borrará. ¿Continuar?')">

Eliminar

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="9">No se encontraron productos.</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>
</div>

<a href="panel.php" class="boton gris">Volver al panel</a>

</div>

</body>
</html>