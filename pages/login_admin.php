<?php
session_start();

include("../includes/conexion.php");

$error = "";

if (isset($_SESSION["admin_id"])) {
    header("Location: ../admin/panel.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";

    $consulta = $conn->prepare(
        "SELECT id, usuario, password, rol
         FROM usuarios
         WHERE usuario = ? AND rol = 'admin'
         LIMIT 1"
    );

    $consulta->bind_param("s", $usuario);
    $consulta->execute();

    $resultado = $consulta->get_result();

    if ($admin = $resultado->fetch_assoc()) {

        if (password_verify($password, $admin["password"])) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_usuario"] = $admin["usuario"];
            $_SESSION["admin_rol"] = $admin["rol"];

            header("Location: ../admin/panel.php");
            exit;

        } else {
            $error = "Contraseña incorrecta.";
        }

    } else {
        $error = "Usuario administrador no encontrado.";
    }

    $consulta->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Administración | Joyas Dayanna</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    background: #090909;
    color: white;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.contenedor {
    width: 100%;
    max-width: 950px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: #151515;
    border: 1px solid #b89635;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 0 30px rgba(212,175,55,0.15);
}

.imagen {
    min-height: 520px;
    position: relative;
    background: #000;
}

.imagen img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: absolute;
    inset: 0;
}

.contenido {
    padding: 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
}

.logo {
    color: #d4af37;
    font-size: 30px;
    font-weight: bold;
    letter-spacing: 2px;
}

.logo span {
    color: white;
}

.lema {
    color: #c9a94e;
    font-size: 13px;
    margin-top: 10px;
    margin-bottom: 30px;
}

h2 {
    color: #d4af37;
    margin-bottom: 10px;
}

.descripcion {
    color: #aaa;
    font-size: 14px;
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 14px;
    margin-bottom: 15px;
    background: #252525;
    color: white;
    border: 1px solid #555;
    border-radius: 7px;
    outline: none;
}

input:focus {
    border-color: #d4af37;
}

button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #d4af37, #a67c20);
    border: none;
    border-radius: 7px;
    color: black;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    opacity: 0.85;
}

.error {
    background: #421c1c;
    color: #ff7777;
    padding: 12px;
    border-radius: 7px;
    font-size: 14px;
}

.volver {
    display: inline-block;
    color: #d4af37;
    margin-top: 25px;
    text-decoration: none;
}

.pie {
    color: #777;
    font-size: 12px;
    margin-top: 30px;
}

@media(max-width: 700px) {
    .contenedor {
        grid-template-columns: 1fr;
        max-width: 430px;
    }

    .imagen {
        min-height: 230px;
        position: relative;
    }

    .contenido {
        padding: 30px 25px;
    }
}
</style>

</head>

<body>

<div class="contenedor">

    <div class="imagen">
        <img src="../assets/img/joyas.jpg"
             alt="Colección de Joyas Dayanna">
    </div>

    <div class="contenido">

        <div class="logo">
            JOYAS <span>DAYANNA</span>
        </div>

        <p class="lema">
            Diseño exclusivo en oro 18 Kltes
        </p>

        <h2>Panel de Administración</h2>

        <p class="descripcion">
            Bienvenido al sistema administrativo de nuestra joyería.
        </p>

        <?php if ($error !== ""): ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input
                type="text"
                name="usuario"
                placeholder="Usuario administrador"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Contraseña"
                required
            >

            <button type="submit">
                INICIAR SESIÓN
            </button>

        </form>

        <a href="../index.php" class="volver">
            ← Volver a la tienda
        </a>

        <div class="pie">
            JOYAS DAYANNA © 2026
        </div>

    </div>

</div>

</body>
</html>