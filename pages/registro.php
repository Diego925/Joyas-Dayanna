<?php
session_start();
include("../includes/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $apellido = trim($_POST["apellido"]);
    $usuario = trim($_POST["usuario"]);
    $correo = trim($_POST["correo"]);
    $telefono = trim($_POST["telefono"]);
    $ci = trim($_POST["ci"]);
    $direccion = trim($_POST["direccion"]);

    $password = $_POST["password"];
    $confirmar_password = $_POST["confirmar_password"];

    if ($password !== $confirmar_password) {

        $mensaje = "Las contraseñas no coinciden.";

    } elseif (strlen($password) < 8) {

        $mensaje = "La contraseña debe tener al menos 8 caracteres.";

    } else {

        $password_segura = password_hash($password, PASSWORD_DEFAULT);

        $conn->begin_transaction();

        try {

            $sql = "INSERT INTO usuarios (usuario, correo, password, rol)
                    VALUES (?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $rol = "cliente";

            $stmt->bind_param("ssss", $usuario, $correo, $password_segura, $rol);
            $stmt->execute();

            $usuario_id = $conn->insert_id;

            $sql2 = "INSERT INTO clientes
                    (usuario_id, nombre, apellido, telefono, ci, direccion)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt2 = $conn->prepare($sql2);

            $stmt2->bind_param(
                "isssss",
                $usuario_id,
                $nombre,
                $apellido,
                $telefono,
                $ci,
                $direccion
            );

            $stmt2->execute();

            $conn->commit();

            $mensaje = "¡Cuenta creada correctamente! Ya puedes iniciar sesión.";

        } catch (Exception $e) {

            $conn->rollback();

            if ($e->getCode() == 1062) {
                $mensaje = "El usuario o correo ya está registrado.";
            } else {
                $mensaje = "No se pudo registrar. Verifica los datos.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Crear cuenta - Joyas Dayanna</title>

<style>

* {
    box-sizing: border-box;
}

body {
    background: #111;
    color: white;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
}

.contenedor {
    max-width: 450px;
    margin: 30px auto;
    background: #222;
    padding: 25px;
    border: 1px solid gold;
    border-radius: 12px;
}

h1 {
    color: gold;
    text-align: center;
}

p {
    text-align: center;
    color: #ccc;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    box-sizing: border-box;
    border-radius: 5px;
    border: 1px solid #555;
    background: #333;
    color: white;
    font-size: 15px;
}

input::placeholder,
textarea::placeholder {
    color: #bbb;
}

textarea {
    resize: vertical;
    min-height: 80px;
}

.campo-password {
    position: relative;
    width: 100%;
}

.campo-password input {
    padding-right: 55px;
}

.boton-ojo {
    position: absolute;
    right: 5px;
    top: 8px;
    width: 42px;
    height: 40px;
    margin: 0;
    padding: 0;
    background: transparent;
    color: gold;
    border: none;
    font-size: 22px;
    cursor: pointer;
}

.boton-ojo:hover {
    background: transparent;
}

button {
    width: 100%;
    padding: 12px;
    background: gold;
    color: black;
    border: none;
    font-weight: bold;
    cursor: pointer;
    border-radius: 5px;
    margin-top: 10px;
}

button:hover {
    background: #e6c200;
}

.mensaje {
    text-align: center;
    color: gold;
    margin: 15px 0;
}

a {
    color: gold;
    text-decoration: none;
}

.foto {
    text-align: center;
    margin-bottom: 20px;
}

.foto img {
    width: 100%;
    max-width: 320px;
    height: auto;
    object-fit: contain;
    border: 2px solid gold;
    border-radius: 10px;
}

</style>

</head>

<body>

<div class="contenedor">

    <div class="foto">
        <img src="../assets/img/joyas.jpg" alt="Joyas Dayanna">
    </div>

    <h1>Joyas Dayanna</h1>

    <p>Diseño exclusivo en oro 18 Kltes</p>

    <h2>Crear mi cuenta</h2>

    <?php if ($mensaje != ""): ?>
        <div class="mensaje">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="nombre" placeholder="Nombre" required>

        <input type="text" name="apellido" placeholder="Apellido" required>

        <input type="text" name="usuario" placeholder="Nombre de usuario" required>

        <input type="email" name="correo" placeholder="Correo electrónico" required>

        <input type="text" name="telefono" placeholder="Teléfono" required>

        <input type="text" name="ci" placeholder="Carnet de identidad" required>

        <textarea name="direccion" placeholder="Dirección" required></textarea>

        <label>Contraseña:</label>

        <div class="campo-password">

            <input
                type="password"
                name="password"
                id="password"
                placeholder="Mínimo 8 caracteres"
                minlength="8"
                required
            >

            <button
                type="button"
                class="boton-ojo"
                onclick="mostrarPassword('password', 'ojo1')"
                id="ojo1"
            >👁</button>

        </div>

        <label>Confirmar contraseña:</label>

        <div class="campo-password">

            <input
                type="password"
                name="confirmar_password"
                id="confirmar_password"
                placeholder="Vuelve a escribir tu contraseña"
                minlength="8"
                required
            >

            <button
                type="button"
                class="boton-ojo"
                onclick="mostrarPassword('confirmar_password', 'ojo2')"
                id="ojo2"
            >👁</button>

        </div>

        <button type="submit">Crear cuenta</button>

    </form>

    <p>
        <a href="login_cliente.php">¿Ya tienes cuenta? Iniciar sesión</a>
    </p>

    <p>
        <a href="../index.php">Volver a la tienda</a>
    </p>

</div>

<script>

function mostrarPassword(campoId, ojoId) {

    const campo = document.getElementById(campoId);
    const ojo = document.getElementById(ojoId);

    if (campo.type === "password") {

        campo.type = "text";
        ojo.innerHTML = "🙈";

    } else {

        campo.type = "password";
        ojo.innerHTML = "👁";

    }
}

</script>

</body>
</html>