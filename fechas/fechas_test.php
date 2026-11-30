<?php
// Imprimir en PHP -> echo
	// http://localhost/adso3410390/fechas_test.php
	echo " Fecha Actual ";
	echo date (" Y-m-d- H:i:s ");
	date_default_timezone_set("America/Bogota");

	echo "<br>";
	echo date('d-m-Y h:i:s A'); 
// Salida ej: 26-10-2026 02:30:15 PM


	echo "<br>";
	echo date('l, F j, Y'); 
// Salida ej: Monday, October 26, 2026


	echo "<br>";
	$fecha = new DateTime();
echo $fecha->format('d/m/Y H:i'); 
// Salida ej: 26/10/2026 14:30


	echo "<br>";
function obtenerFechaFormateada() {
    // 1. Asegurar la zona horaria correcta (ajusta según tu país si es necesario)
    date_default_timezone_set('America/Bogota');

    // 2. Traductores manuales en español
    $dias = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
    $meses = ["", "enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];

    // 3. Extraer los números correspondientes a la fecha actual
    $numeroDiaSemana = date('w'); // 0 (domingo) a 6 (sábado)
    $diaMes = date('j');          // 1 a 31
    $numeroMes = date('n');       // 1 (enero) a 12 (diciembre)
    $anio = date('Y');            // 2026
    $horaMinutos = date('H:i');   // 12:30

    // 4. Construir y retornar la frase exacta
    return "Hoy es " . $dias[$numeroDiaSemana] . " " . $diaMes . " de " . $meses[$numeroMes] . " de " . $anio . " y son las " . $horaMinutos;
}

// Para mostrarla en tu página:
echo obtenerFechaFormateada();
// Salida exacta: Hoy es lunes 26 de octubre de 2026 y son las 12:30

?>