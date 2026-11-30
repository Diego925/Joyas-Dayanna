<?php
session_start();

include("../includes/conexion.php");

$titulo = "Finalizar compra | Joyas Dayanna";
$error = "";

$qr = "/joyeria%20dayanna/assets/img/qr_bnb.png";
$carpetaComprobantes = __DIR__ . "/../assets/comprobantes/";

if (!is_dir($carpetaComprobantes)) {
    mkdir($carpetaComprobantes, 0777, true);
}

if (!is_dir($carpetaComprobantes)) {
    mkdir($carpetaComprobantes, 0755, true);
}

// Confirmacion del pedido
if (
    isset($_GET['compra']) &&
    $_GET['compra'] === 'ok' &&
    !empty($_SESSION['pedido_exito'])
) {
    include("../includes/header.php");
?>

<style>
body {
    background:#0b0b0b !important;
    color:white;
}
.resultado {
    max-width:650px;
    margin:60px auto;
    padding:35px;
    text-align:center;
    background:#151515;
    border:1px solid gold;
    border-radius:15px;
}
.resultado h1 {
    color:gold;
}
.resultado a {
    display:inline-block;
    padding:13px 25px;
    background:gold;
    color:black;
    text-decoration:none;
    border-radius:8px;
}
</style>

<div class="resultado">
    <h1>¡Pedido registrado!</h1>
    <p>Gracias por elegir Joyas Dayanna, donde cada detalle tiene su encanto.</p>

    <h2>Pedido N.º <?php echo (int)$_SESSION['pedido_exito']; ?></h2>

    <p>Tu comprobante será revisado por nuestro equipo.</p>
    <p>Tu pedido quedará pendiente hasta verificar el pago.</p>

    <a href="catalogo.php">Seguir comprando</a>
</div>

<?php
    unset($_SESSION['pedido_exito']);
    include("../includes/footer.php");
    $conn->close();
    exit;
}

// Verificar carrito
if (empty($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit;
}

// Calcular total y verificar productos
$total = 0;
$productos = [];

foreach ($_SESSION['carrito'] as $id => $cantidad) {

    $id = (int)$id;
    $cantidad = (int)$cantidad;

    $consulta = $conn->prepare(
        "SELECT id, nombre, precio, stock
         FROM productos
         WHERE id = ? AND estado = 'activo'"
    );

    $consulta->bind_param("i", $id);
    $consulta->execute();

    $producto = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if (
        !$producto ||
        $cantidad < 1 ||
        $cantidad > $producto['stock']
    ) {
        die("Uno de los productos no está disponible o no tiene stock suficiente.");
    }

    $subtotal = round((float)$producto['precio'] * $cantidad, 2);
    $total += $subtotal;

    $productos[] = [
        "id" => $id,
        "nombre" => $producto['nombre'],
        "cantidad" => $cantidad,
        "precio" => (float)$producto['precio'],
        "subtotal" => $subtotal
    ];
}

$total = round($total, 2);
$montoMinimo = round($total * 0.30, 2);

// Procesar compra
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["confirmar_compra"])
) {

    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $ci = trim($_POST["ci"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");

    $montoIngresado = trim($_POST["monto_pago"] ?? "");

    if (
        $nombre === "" ||
        $apellido === "" ||
        $ci === "" ||
        $telefono === "" ||
        $direccion === ""
    ) {
        $error = "Completa todos los datos del comprador.";
    } elseif (
        $montoIngresado === "" ||
        !is_numeric($montoIngresado)
    ) {
        $error = "Ingresa un monto de pago válido.";
    } else {

        $pago = round((float)$montoIngresado, 2);
        $saldo = round($total - $pago, 2);

        if ($pago < $montoMinimo) {
            $error = "El pago no puede ser inferior al 30% del pedido.";
        } elseif ($pago > $total) {
            $error = "El pago no puede ser superior al total del pedido.";
        } elseif (
            !isset($_FILES["comprobante"]) ||
            $_FILES["comprobante"]["error"] !== UPLOAD_ERR_OK
        ) {
            $error = "Debes adjuntar tu comprobante de pago.";
        } else {

            $archivo = $_FILES["comprobante"];

            $permitidos = [
                "image/jpeg" => "jpg",
                "image/jpg" => "jpg",
                "image/pjpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $mime = (new finfo(FILEINFO_MIME_TYPE))
                ->file($archivo["tmp_name"]);

           if (
    !isset($permitidos[$mime]) ||
    $archivo["size"] > 5 * 1024 * 1024
) {
    $error = "Formato detectado: " . $mime .
             " | Tamaño: " . round($archivo["size"] / 1024 / 1024, 2) .
             " MB | Máximo permitido: 5 MB.";
}else {

                $nombreArchivo = bin2hex(random_bytes(16))
                    . "." . $permitidos[$mime];

                $rutaArchivo = $carpetaComprobantes . $nombreArchivo;

                if (
                    !move_uploaded_file(
                        $archivo["tmp_name"],
                        $rutaArchivo
                    )
                ) {
                    $error = "No se pudo guardar el comprobante.";
                } else {

                    try {

                        $conn->begin_transaction();

                        // Verificar inventario
                        foreach ($productos as $item) {

                            $consulta = $conn->prepare(
                                "SELECT stock
                                 FROM productos
                                 WHERE id = ? AND estado = 'activo'
                                 FOR UPDATE"
                            );

                            $consulta->bind_param("i", $item["id"]);
                            $consulta->execute();

                            $stock = $consulta->get_result()->fetch_assoc();
                            $consulta->close();

                            if (
                                !$stock ||
                                $item["cantidad"] > $stock["stock"]
                            ) {
                                throw new Exception(
                                    "Stock insuficiente para " . $item["nombre"]
                                );
                            }
                        }

                        // Registrar cliente
                        $consulta = $conn->prepare(
                            "INSERT INTO clientes
                            (usuario_id, nombre, apellido, telefono, ci, direccion)
                            VALUES (NULL, ?, ?, ?, ?, ?)"
                        );

                        $consulta->bind_param(
                            "sssss",
                            $nombre,
                            $apellido,
                            $telefono,
                            $ci,
                            $direccion
                        );

                        $consulta->execute();
                        $clienteId = $conn->insert_id;
                        $consulta->close();

                        // Registrar pedido
                        $estadoPedido = "pendiente";

                        $consulta = $conn->prepare(
                            "INSERT INTO pedidos
                            (cliente_id, total, estado)
                            VALUES (?, ?, ?)"
                        );

                        $consulta->bind_param(
                            "ids",
                            $clienteId,
                            $total,
                            $estadoPedido
                        );

                        $consulta->execute();
                        $pedidoId = $conn->insert_id;
                        $consulta->close();

                        // Registrar detalle y descontar stock
                        foreach ($productos as $item) {

                            $consulta = $conn->prepare(
                                "INSERT INTO detalle_pedido
                                (pedido_id, producto_id, cantidad, precio, subtotal)
                                VALUES (?, ?, ?, ?, ?)"
                            );

                            $consulta->bind_param(
                                "iiidd",
                                $pedidoId,
                                $item["id"],
                                $item["cantidad"],
                                $item["precio"],
                                $item["subtotal"]
                            );

                            $consulta->execute();
                            $consulta->close();

                            $consulta = $conn->prepare(
                                "UPDATE productos
                                 SET stock = stock - ?
                                 WHERE id = ? AND stock >= ?"
                            );

                            $consulta->bind_param(
                                "iii",
                                $item["cantidad"],
                                $item["id"],
                                $item["cantidad"]
                            );

                            $consulta->execute();

                            if ($consulta->affected_rows !== 1) {
                                throw new Exception(
                                    "No se pudo actualizar el inventario."
                                );
                            }

                            $consulta->close();
                        }

                       // Registrar pago
$metodo = "QR BNB";
$estadoPago = "pendiente";

$consulta = $conn->prepare(
    "INSERT INTO pagos
    (pedido_id, metodo_pago, monto, monto_total,
     saldo_pendiente, comprobante, estado)
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$consulta->bind_param(
    "isdddss",
    $pedidoId,
    $metodo,
    $pago,
    $total,
    $saldo,
    $nombreArchivo,
    $estadoPago
);

$consulta->execute();
$consulta->close();

                        $conn->commit();

                        $_SESSION["carrito"] = [];
                        $_SESSION["pedido_exito"] = $pedidoId;

                        header("Location: finalizar_compra.php?compra=ok");
                        exit;

                    } catch (Throwable $e) {

                        $conn->rollback();

                        if (file_exists($rutaArchivo)) {
                            unlink($rutaArchivo);
                        }

                        $error = "No se pudo registrar el pedido. "
                               . "Verifica los datos e intenta nuevamente.";
                    }
                }
            }
        }
    }
}

include("../includes/header.php");
?>

<style>
body {
    background:#0b0b0b !important;
    color:white !important;
}

.pago-contenedor {
    max-width:1100px;
    margin:45px auto;
    padding:20px;
}

.pago-titulo {
    text-align:center;
    color:gold;
    font-size:34px;
    margin-bottom:30px;
}

.pago-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.pago-card {
    background:#151515;
    border:1px solid #b8962e;
    border-radius:15px;
    padding:28px;
}

.pago-card h2 {
    color:gold;
    border-bottom:1px solid #555;
    padding-bottom:12px;
}

.pago-card label {
    display:block;
    color:gold;
    margin:15px 0 8px;
}

.pago-card input,
.pago-card textarea {
    box-sizing:border-box;
    width:100%;
    padding:12px;
    background:#090909;
    border:1px solid #777;
    border-radius:7px;
    color:white;
}

.linea-producto {
    display:flex;
    justify-content:space-between;
    gap:12px;
    padding:12px 0;
    border-bottom:1px solid #333;
}

.total-pago {
    color:gold;
    font-size:25px;
}

.qr-imagen {
    display:block;
    width:230px;
    max-width:100%;
    margin:20px auto;
    background:white;
    padding:10px;
    border-radius:10px;
}

.btn-pago {
    width:100%;
    margin-top:20px;
    padding:15px;
    background:gold;
    color:black;
    font-weight:bold;
    border:0;
    border-radius:8px;
    cursor:pointer;
}

.error-pago {
    padding:15px;
    background:#511;
    border:1px solid red;
    border-radius:8px;
    margin-bottom:20px;
}

.info-pago {
    padding:15px;
    border:1px solid #777;
    border-radius:8px;
    background:#090909;
    margin:15px 0;
}

@media(max-width:750px) {
    .pago-grid {
        grid-template-columns:1fr;
    }
}
</style>

<section class="pago-contenedor">

<h1 class="pago-titulo">Finalizar compra</h1>

<?php if ($error !== ""): ?>
    <div class="error-pago">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="pago-grid">

    <div class="pago-card">

        <h2>Resumen de tu pedido</h2>

        <?php foreach ($productos as $item): ?>
            <div class="linea-producto">
                <span>
                    <?php echo htmlspecialchars($item["nombre"]); ?>
                    x <?php echo $item["cantidad"]; ?>
                </span>

                <strong>
                    Bs <?php echo number_format($item["subtotal"], 2); ?>
                </strong>
            </div>
        <?php endforeach; ?>

        <h3 class="total-pago">
            Total: Bs <?php echo number_format($total, 2); ?>
        </h3>

        <h2>Pago mediante QR BNB</h2>

        <img src="<?php echo htmlspecialchars($qr); ?>"
             alt="QR del Banco Nacional de Bolivia"
             class="qr-imagen">

        <p style="text-align:center;color:#ccc;">
            Escanea el QR desde tu aplicación bancaria
            e ingresa el monto que elegiste pagar.
        </p>

        <p style="color:#aaa;text-align:center;">
            Comprueba el nombre del beneficiario antes de pagar.
        </p>

    </div>

    <div class="pago-card">

        <h2>Datos del comprador</h2>

        <form method="POST"
              action="finalizar_compra.php"
              enctype="multipart/form-data">

            <label>Nombre:</label>
            <input type="text"
                   name="nombre"
                   required
                   value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">

            <label>Apellido:</label>
            <input type="text"
                   name="apellido"
                   required
                   value="<?php echo htmlspecialchars($_POST['apellido'] ?? ''); ?>">

            <label>Carnet de identidad:</label>
            <input type="text"
                   name="ci"
                   required
                   value="<?php echo htmlspecialchars($_POST['ci'] ?? ''); ?>">

            <label>Teléfono:</label>
            <input type="tel"
                   name="telefono"
                   required
                   value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>">

            <label>Dirección de entrega:</label>
            <textarea name="direccion"
                      required><?php echo htmlspecialchars($_POST['direccion'] ?? ''); ?></textarea>

            <h2>¿Cuánto deseas pagar?</h2>

            <div class="info-pago">

                <p>
                    <strong>Total del pedido:</strong>
                    Bs <?php echo number_format($total, 2); ?>
                </p>

                <p style="color:gold;">
                    <strong>Pago mínimo del 30%:</strong>
                    Bs <?php echo number_format($montoMinimo, 2); ?>
                </p>

                <label>Monto a pagar (Bs):</label>

                <input type="number"
                       name="monto_pago"
                       id="monto_pago"
                       min="<?php echo htmlspecialchars((string)$montoMinimo); ?>"
                       max="<?php echo htmlspecialchars((string)$total); ?>"
                       step="0.01"
                       required
                       value="<?php echo htmlspecialchars($_POST['monto_pago'] ?? ''); ?>"
                       placeholder="Escribe cuánto deseas pagar">

                <p id="saldo_mostrado" style="color:white;">
                    Saldo pendiente: Bs <?php echo number_format($total, 2); ?>
                </p>

                <p id="aviso_monto" style="color:#e0b84c;"></p>

            </div>

            <label>Comprobante de pago:</label>

            <input type="file"
                   name="comprobante"
                   accept="image/jpeg,image/png,image/webp"
                   required>

            <p style="color:#aaa;font-size:14px;">
                Puedes adjuntar una imagen JPG, PNG o WEBP.
                Máximo 5 MB.
            </p>

            <button type="submit"
                    name="confirmar_compra"
                    value="1"
                    class="btn-pago">
                Registrar mi pedido y pago
            </button>

        </form>

        <a href="carrito.php"
           style="display:block;text-align:center;color:gold;margin-top:20px;">
            ← Volver al carrito
        </a>

    </div>

</div>
</section>

<script>
const totalCompra = <?php echo json_encode($total); ?>;
const montoMinimo = <?php echo json_encode($montoMinimo); ?>;

const campoPago = document.getElementById("monto_pago");
const saldoTexto = document.getElementById("saldo_mostrado");
const avisoMonto = document.getElementById("aviso_monto");

function actualizarPago() {

    let monto = parseFloat(campoPago.value);

    if (isNaN(monto)) {
        saldoTexto.textContent =
            "Saldo pendiente: Bs " + totalCompra.toFixed(2);
        avisoMonto.textContent = "";
        return;
    }

    if (monto < montoMinimo) {

        saldoTexto.textContent = "Monto inferior al mínimo permitido.";

        avisoMonto.textContent =
            "El pago mínimo es Bs " + montoMinimo.toFixed(2);

    } else if (monto > totalCompra) {

        saldoTexto.textContent = "El monto supera el total.";

        avisoMonto.textContent =
            "No puedes pagar más de Bs " + totalCompra.toFixed(2);

    } else {

        let saldo = totalCompra - monto;

        saldoTexto.textContent =
            "Saldo pendiente: Bs " + saldo.toFixed(2);

        avisoMonto.textContent =
            "Monto válido. Puedes continuar.";

    }
}

campoPago.addEventListener("input", actualizarPago);

actualizarPago();
</script>

<?php
include("../includes/footer.php");
$conn->close();
?>