<?php
session_start();
include("../includes/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];

    $sql = "SELECT u.id AS usuario_id, u.usuario, u.correo, u.password,
                   c.id AS cliente_id, c.nombre, c.apellido
            FROM usuarios u
            INNER JOIN clientes c ON u.id = c.usuario_id
            WHERE (u.usuario = ? OR u.correo = ?)
            AND u.rol = 'cliente'
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $usuario, $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $cliente = $resultado->fetch_assoc();

        if (password_verify($password, $cliente["password"])) {

            $_SESSION["cliente_id"] = $cliente["cliente_id"];
            $_SESSION["usuario_id"] = $cliente["usuario_id"];
            $_SESSION["nombre_cliente"] = $cliente["nombre"];
            $_SESSION["apellido_cliente"] = $cliente["apellido"];

            header("Location: catalogo.php");
            exit;

        } else {
            $mensaje = "Contraseña incorrecta.";
        }

    } else {
        $mensaje = "Usuario o correo no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Iniciar sesión - Joyas Dayanna</title>

<style>
* {
    box-sizing: border-box;
}

body {
    background: #111;
    color: white;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 30px;
}

.contenedor {
    max-width: 400px;
    margin: 40px auto;
    background: #1c1c1c;
    padding: 30px;
    border-radius: 15px;
    border: 1px solid gold;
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

h1 {
    text-align: center;
    color: gold;
}

p {
    text-align: center;
    color: #ddd;
}

label {
    display: block;
    margin-top: 15px;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border-radius: 8px;
    border: 1px solid gold;
    background: #333;
    color: white;
    font-size: 15px;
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

.boton-ingresar {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: gold;
    color: black;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    font-size: 15px;
}

.boton-ingresar:hover {
    background: #e6c200;
}

.mensaje {
    color: gold;
    text-align: center;
    margin-top: 15px;
}

a {
    color: gold;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="contenedor">

    <h1>Joyas Dayanna</h1>

    <div class="foto">
        <img src="../assets/img/joyas.jpg" alt="Joyas Dayanna">
    </div>

    <p>Diseño exclusivo en oro 18 Kltes</p>

    <h2 style="text-align:center;">Iniciar sesión</h2>

    <?php if ($mensaje != "") { ?>
        <div class="mensaje">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Usuario o correo electrónico:</label>
        <input type="text" name="usuario" required>

        <label>Contraseña:</label>

        <div class="campo-password">

            <input
                type="password"
                name="password"
                id="password"
                required
            >

            <button
                type="button"
                class="boton-ojo"
                id="ojo"
                onclick="mostrarPassword()"
                aria-label="Mostrar contraseña"
            >👁</button>

        </div>

        <button type="submit" class="boton-ingresar">
            Ingresar
        </button>

    </form>

    <p>¿No tienes cuenta?</p>

    <p>
        <a href="registro.php">Crear cuenta</a>
    </p>

    <p style="margin-top:25px;">
        <a href="../index.php"
           style="display:block; background:#333; color:gold;
           padding:12px; border:1px solid gold; border-radius:8px;">
            Entrar como invitado
        </a>
    </p>

</div>

<script>
function mostrarPassword() {

    const campo = document.getElementById("password");
    const ojo = document.getElementById("ojo");

    if (campo.type === "password") {

        campo.type = "text";
        ojo.innerHTML = "🙈";
        ojo.setAttribute("aria-label", "Ocultar contraseña");

    } else {

        campo.type = "password";
        ojo.innerHTML = "👁";
        ojo.setAttribute("aria-label", "Mostrar contraseña");

    }
}
</script>

</body>
</html>