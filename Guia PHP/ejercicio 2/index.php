<?php
require_once "Cuenta.php";

// Creamos dos cuentas de ejemplo para probar todas las operaciones
$cuentaPrincipal = new Cuenta("001-123", "Valeria Murillo", 500000, "Ahorros");
$otroUsuario = new Cuenta("001-456", "Andrés Gómez", 150000, "Ahorros");

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST["accion"];
    $monto = (float) $_POST["monto"];
    $factura = $_POST["factura"];

    if ($accion == "ingresar") {
        $resultado = $cuentaPrincipal->ingresarDinero($monto);
    } elseif ($accion == "retirar") {
        $resultado = $cuentaPrincipal->retirarDinero($monto);
    } elseif ($accion == "factura") {
        if ($factura == "") {
            $factura = "Factura general";
        }
        $resultado = $cuentaPrincipal->pagarFactura($monto, $factura);
    } elseif ($accion == "transferir") {
        $resultado = $cuentaPrincipal->transferirSaldo($monto, $otroUsuario);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 - Clase Cuenta</title>
</head>
<body>
    <h2>Gestión de Cuenta Bancaria</h2>

    <p>
        <strong>Cuenta principal:</strong> <?php echo $cuentaPrincipal->numeroCuenta; ?> |
        <strong>Titular:</strong> <?php echo $cuentaPrincipal->titular; ?> |
        <strong>Tipo:</strong> <?php echo $cuentaPrincipal->tipoCuenta; ?> |
        <strong>Saldo:</strong> $<?php echo $cuentaPrincipal->saldo; ?>
    </p>

    <p>
        <strong>Otro usuario (destino):</strong> <?php echo $otroUsuario->numeroCuenta; ?> |
        <strong>Titular:</strong> <?php echo $otroUsuario->titular; ?> |
        <strong>Tipo:</strong> <?php echo $otroUsuario->tipoCuenta; ?> |
        <strong>Saldo:</strong> $<?php echo $otroUsuario->saldo; ?>
    </p>

    <?php if ($resultado != ""): ?>
        <p><strong>Resultado:</strong> <?php echo $resultado; ?></p>
    <?php endif; ?>

    <form method="post">
        <label>¿Qué acción deseas realizar?</label><br>
        <select name="accion">
            <option value="ingresar">Ingresar dinero</option>
            <option value="retirar">Retirar dinero</option>
            <option value="factura">Pagar factura</option>
            <option value="transferir">Transferir saldo a <?php echo $otroUsuario->titular; ?></option>
        </select><br><br>

        <label>Nombre o concepto de la factura (solo si pagas factura):</label><br>
        <input type="text" name="factura" placeholder="Ej: Recibo de luz"><br><br>

        <label>Valor / Monto:</label><br>
        <input type="number" step="0.01" name="monto" required><br><br>

        <input type="submit" value="Ejecutar">
    </form>
</body>
</html>