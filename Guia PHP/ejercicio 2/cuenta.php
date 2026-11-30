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
            $this->saldo = $this->saldo + $monto;
            return "Ingreso exitoso. Nuevo saldo de " . $this->titular . ": $" . $this->saldo;
        }
        return "El monto a ingresar debe ser mayor que 0.";
    }

    public function retirarDinero($monto)
    {
        if ($monto > 0 && $monto <= $this->saldo) {
            $this->saldo = $this->saldo - $monto;
            return "Retiro exitoso. Nuevo saldo de " . $this->titular . ": $" . $this->saldo;
        }
        return "No se pudo retirar: verifica el monto o el saldo disponible.";
    }

    public function pagarFactura($valor, $factura)
    {
        if ($valor > 0 && $valor <= $this->saldo) {
            $this->saldo = $this->saldo - $valor;
            return "Factura '" . $factura . "' pagada por $" . $valor . ". Nuevo saldo: $" . $this->saldo;
        }
        return "No hay saldo suficiente para pagar la factura.";
    }

    public function transferirSaldo($monto, $cuentaDestino)
    {
        if ($monto > 0 && $monto <= $this->saldo) {
            $this->saldo = $this->saldo - $monto;
            $cuentaDestino->saldo = $cuentaDestino->saldo + $monto;
            return "Transferencia de $" . $monto . " a " . $cuentaDestino->titular . " realizada. Nuevo saldo: $" . $this->saldo;
        }
        return "No se pudo realizar la transferencia: verifica el monto o el saldo.";
    }
}
?>