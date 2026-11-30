<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Empleado</title>
</head>
<body>
    <?php
    include "clases/Empleado.class.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $empleado = new Empleado();

        $empleado->inicializar(
            $_POST["nombre"],
            $_POST["sueldo"],
            $_POST["email"],
            $_POST["fecha_nacimiento"],
            $_POST["peso"],
            $_POST["altura"]
        );

        $empleado->imprimir();
    } else {
        echo "No se recibieron datos por POST.";
    }
    ?>
    <br>
    <a href="index.php">Volver al formulario</a>
</body>
</html>
```[cite: 16]

---

## Ejercicio 2: Clase `Cuenta` con operaciones básicas

Aquí tienes la clase `Cuenta` en `clases/Cuenta.php` y una interfaz sencilla en `cuenta_basica.php` para probar ingresar, retirar, pagar factura y transferir[cite: 17].

### 1. `clases/Cuenta.php`
```php
<?php
class Cuenta
{
    public $numeroCuenta;
    public $titular;
    public $saldo;
    public $tipoCuenta;

    public function __construct($numeroCuenta, $titular, $saldo, $tipoCuenta)
    {
        $this->numeroCuenta = $numeroCuenta;
        $this->titular = $titular;
        $this->saldo = $saldo;
        $this->tipoCuenta = $tipoCuenta;
    }

    public function ingresarDinero($monto)
    {
        if ($monto > 0) {
            $this->saldo += $monto;
            return "Ingreso exitoso. Nuevo saldo de {$this->titular}: $" . $this->saldo;
        }
        return "El monto a ingresar debe ser mayor a 0.";
    }

    public function retirarDinero($monto)
    {
        if ($monto > 0 && $monto <= $this->saldo) {
            $this->saldo -= $monto;
            return "Retiro exitoso. Nuevo saldo de {$this->titular}: $" . $this->saldo;
        }
        return "Saldo insuficiente o monto inválido para retirar.";
    }

    public function pagarFactura($valorFactura, $descripcion = "Factura")
    {
        if ($valorFactura > 0 && $valorFactura <= $this->saldo) {
            $this->saldo -= $valorFactura;
            return "Pago de '{$descripcion}' realizado. Nuevo saldo: $" . $this->saldo;
        }
        return "No hay saldo suficiente para pagar la factura.";
    }

    public function transferirSaldo($monto, $cuentaDestino)
    {
        if ($monto > 0 && $monto <= $this->saldo) {
            $this->saldo -= $monto;
            $cuentaDestino->saldo += $monto;
            return "Transferencia de $" . $monto . " hacia {$cuentaDestino->titular} realizada. Tu nuevo saldo es: $" . $this->saldo;
        }
        return "No se pudo realizar la transferencia. Verifica el saldo.";
    }
}
?>