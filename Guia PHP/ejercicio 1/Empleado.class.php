<?php
class Empleado
{
    public $nombre;
    public $sueldo;
    public $email;
    public $fechaNacimiento;
    public $peso;
    public $altura;

    public function inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura)
    {
        $this->nombre = $nombre;
        $this->sueldo = $sueldo;
        $this->email = $email;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    private function debePagarImpuestos($sueldo)
    {
        if ($sueldo > 2000000) {
            return true;
        } else {
            return false;
        }
    }

    public function calcularEdad()
    {
        $nacimiento = new DateTime($this->fechaNacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($nacimiento)->y;
        return $edad;
    }

    public function imprimir()
    {
        echo "<h3>Datos del Empleado</h3>";
        echo "Nombre: " . $this->nombre . "<br>";
        echo "Sueldo: $" . number_format($this->sueldo, 0, ",", ".") . "<br>";
        echo "Email: " . $this->email . "<br>";
        echo "Fecha de nacimiento: " . $this->fechaNacimiento . "<br>";
        echo "Peso: " . $this->peso . " kg<br>";
        echo "Altura: " . $this->altura . " m<br><br>";

        if ($this->debePagarImpuestos($this->sueldo)) {
            echo $this->nombre . " debe pagar impuestos.<br>";
        } else {
            echo $this->nombre . " NO debe pagar impuestos.<br>";
        }

        $edad = $this->calcularEdad();
        echo "Edad: " . $edad . " años. ";
        if ($edad >= 18) {
            echo "Puede votar.<br>";
        } else {
            echo "NO puede votar.<br>";
        }
    }
}
?>