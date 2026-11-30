<?php
require_once "Cuenta.php";
session_start();

// Creamos el vector de cuentas dentro de $_SESSION si todavía no existe
if (!isset($_SESSION["cuentas"])) {
    $_SESSION["cuentas"] = array();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipoOperacion = $_POST["tipo_operacion"];

    // Opción A: Crear una nueva cuenta y guardarla en el vector de sesión
    if ($tipoOperacion == "crear") {
        $numero = trim($_POST["numero_cuenta"]);
        $titular = trim($_POST["titular"]);
        $saldoInicial = (float) $_POST["saldo_inicial"];
        $tipoCuenta = $_POST["tipo_cuenta"];

        if (!isset($_SESSION["cuentas"][$numero])) {
            $nuevaCuenta = new Cuenta($numero, $titular, $saldoInicial, $tipoCuenta);
            $_SESSION["cuentas"][$numero] = $nuevaCuenta;
            $mensaje = "Cuenta #" . $numero . " creada y guardada en la sesión.";
        } else {
            $mensaje = "Ya existe una cuenta registrada con el número #" . $numero . ".";
        }
    }

    // Opción B: Hacer una transacción sobre una cuenta guardada en sesión
    if ($tipoOperacion == "transaccion") {
        $origen = $_POST["cuenta_origen"];
        $accion = $_POST["accion"];
        $monto = (float) $_POST["monto"];
        $factura = $_POST["factura"];

        if (isset($_SESSION["cuentas"][$origen])) {
            $cuentaOrigen = $_SESSION["cuentas"][$origen];

            if ($accion == "ingresar") {
                $mensaje = $cuentaOrigen->ingresarDinero($monto);
            } elseif ($accion == "retirar") {
                $mensaje = $cuentaOrigen->retirarDinero($monto);
            } elseif ($accion == "factura") {
                if ($factura == "") {
                    $factura = "Factura general";
                }
                $mensaje = $cuentaOrigen->pagarFactura($monto, $factura);
            } elseif ($accion == "transferir") {
                $destino = $_POST["cuenta_destino"];
                if ($destino != "" && $destino != $origen && isset($_SESSION["cuentas"][$destino])) {
                    $cuentaDestino = $_SESSION["cuentas"][$destino];
                    $mensaje = $cuentaOrigen->transferirSaldo($monto, $cuentaDestino);
                } else {
                    $mensaje = "Selecciona una cuenta destino diferente a la cuenta de origen.";
                }
            }
        } else {
            $mensaje = "La cuenta de origen seleccionada no existe.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 - Cuentas con Sesión</title>
</head>
<body>
    <h2>Cuentas Bancarias con Variables de Sesión ($_SESSION)</h2>

    <?php if ($mensaje != ""): ?>
        <p><strong>Resultado:</strong> <?php echo $mensaje; ?></p>
    <?php endif; ?>

    <h3>1. Crear nueva cuenta</h3>
    <form method="post">
        <input type="hidden" name="tipo_operacion" value="crear">

        <label>Número de cuenta:</label><br>
        <input type="text" name="numero_cuenta" required><br><br>

        <label>Nombre del titular:</label><br>
        <input type="text" name="titular" required><br><br>

        <label>Saldo inicial:</label><br>
        <input type="number" step="0.01" name="saldo_inicial" required><br><br>

        <label>Tipo de cuenta:</label><br>
        <select name="tipo_cuenta">
            <option value="Ahorros">Ahorros</option>
            <option value="Corriente">Corriente</option>
        </select><br><br>

        <input type="submit" value="Guardar cuenta en sesión">
    </form>

    <hr>

    <h3>2. Realizar transacción</h3>
    <?php if (count($_SESSION["cuentas"]) > 0): ?>
        <form method="post">
            <input type="hidden" name="tipo_operacion" value="transaccion">

            <label>Cuenta origen:</label><br>
            <select name="cuenta_origen">
                <?php foreach ($_SESSION["cuentas"] as $num => $cta): ?>
                    <option value="<?php echo $num; ?>">
                        #<?php echo $cta->numeroCuenta; ?> - <?php echo $cta->titular; ?> (Saldo: $<?php echo $cta->saldo; ?>)
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Acción:</label><br>
            <select name="accion">
                <option value="ingresar">Ingresar dinero</option>
                <option value="retirar">Retirar dinero</option>
                <option value="factura">Pagar factura</option>
                <option value="transferir">Transferir saldo</option>
            </select><br><br>

            <label>Cuenta destino (solo si eliges transferir):</label><br>
            <select name="cuenta_destino">
                <option value="">-- Selecciona --</option>
                <?php foreach ($_SESSION["cuentas"] as $num => $cta): ?>
                    <option value="<?php echo $num; ?>">
                        #<?php echo $cta->numeroCuenta; ?> - <?php echo $cta->titular; ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Concepto de factura (solo si pagas factura):</label><br>
            <input type="text" name="factura" placeholder="Ej: Servicios públicos"><br><br>

            <label>Monto:</label><br>
            <input type="number" step="0.01" name="monto" required><br><br>

            <input type="submit" value="Ejecutar transacción">
        </form>
    <?php else: ?>
        <p>Crea al menos una cuenta primero para poder hacer transacciones.</p>
    <?php endif; ?>

    <hr>

    <h3>3. Cuentas guardadas en la sesión (saldos reales)</h3>
    <?php if (count($_SESSION["cuentas"]) > 0): ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Número de cuenta</th>
                <th>Titular</th>
                <th>Tipo de cuenta</th>
                <th>Saldo real</th>
            </tr>
            <?php foreach ($_SESSION["cuentas"] as $cta): ?>
                <tr>
                    <td><?php echo $cta->numeroCuenta; ?></td>
                    <td><?php echo $cta->titular; ?></td>
                    <td><?php echo $cta->tipoCuenta; ?></td>
                    <td>$<?php echo $cta->saldo; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Aún no hay cuentas en la sesión.</p>
    <?php endif; ?>
</body>
</html>