<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Empleado</title>
</head>
<body>
    <?php
include "Empleado.class.php";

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
