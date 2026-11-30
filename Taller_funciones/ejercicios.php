<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller Funciones PHP</title>
</head>
<body>
    <h2>Ejercicios 1 al 20 - Funciones PHP</h2>

    <?php
    // 1. Fecha y hora del sistema en diferentes formatos
    echo "<h3>1. Fecha y hora</h3>";
    echo date("d/m/Y") . "<br>";
    echo date("Y-m-d H:i:s") . "<br>";
    echo date("l d F Y") . "<br>";

    // 2. Tipos de datos con gettype()
    echo "<h3>2. Tipos de datos</h3>";
    $a = 5;
    $b = "Hola";
    $c = 5.7;
    $d = true;

    echo "a: " . gettype($a) . "<br>";
    echo "b: " . gettype($b) . "<br>";
    echo "c: " . gettype($c) . "<br>";
    echo "d: " . gettype($d) . "<br>";

    // 3. Resultado de isset($b)
    echo "<h3>3. isset(\$b)</h3>";
    var_dump(isset($b));
    echo "<br>";

    // 4. Aplicar unset($b) y mostrar isset($b)
    echo "<h3>4. unset(\$b) e isset(\$b)</h3>";
    unset($b);
    var_dump(isset($b));
    echo "<br>";

    // 5. Resultado de empty($c)
    echo "<h3>5. empty(\$c)</h3>";
    var_dump(empty($c));
    echo "<br>";

    // 6. Arreglo escalar, sort() y rsort()
    echo "<h3>6. Arreglo escalar</h3>";
    $nombres = array("Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro");

    echo "Original:<br>";
    print_r($nombres);
    echo "<br>";

    sort($nombres);
    echo "Ordenado con sort():<br>";
    print_r($nombres);
    echo "<br>";

    rsort($nombres);
    echo "Ordenado con rsort():<br>";
    print_r($nombres);
    echo "<br>";

    // 7. Arreglo asociativo, ksort() y krsort()
    echo "<h3>7. Arreglo asociativo</h3>";
    $ropa = array(
        "Camisa" => 48,
        "Pantalon" => 75,
        "Chaqueta" => 26,
        "Gorra" => 35,
        "Camiseta" => 45,
        "Medias" => 22,
        "Correa" => 17,
        "Zapatos" => 15
    );

    echo "Original:<br>";
    print_r($ropa);
    echo "<br>";

    ksort($ropa);
    echo "Ordenado con ksort():<br>";
    print_r($ropa);
    echo "<br>";

    krsort($ropa);
    echo "Ordenado con krsort():<br>";
    print_r($ropa);
    echo "<br>";

    // 8. Obtener subcadena
    echo "<h3>8. Subcadena</h3>";
    $cadena = "Devuelve una parte del string definida por los parametros start y length.";
    $buscarSubcadena = "definida por los parametros";
    $inicio = strpos($cadena, $buscarSubcadena);
    $subcadena = substr($cadena, $inicio, strlen($buscarSubcadena));
    echo $subcadena . "<br>";

    // 9. Cantidad de caracteres de la frase
    echo "<h3>9. Cantidad de caracteres</h3>";
    $frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";
    echo strlen($frase) . "<br>";

    // 10. Convertir string en arreglo
    echo "<h3>10. String a arreglo</h3>";
    $texto = "Rosa*Juan*Pedro*Jose";
    $arreglo = explode("*", $texto);
    print_r($arreglo);
    echo "<br>";

    // 11. Reemplazar vocales minúsculas por mayúsculas
    echo "<h3>11. Vocales a mayúsculas</h3>";
    $frase2 = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";
    $buscar = array("a", "e", "i", "o", "u");
    $reemplazar = array("A", "E", "I", "O", "U");
    echo str_replace($buscar, $reemplazar, $frase2) . "<br>";

    // Datos base para los ejercicios 12 al 20
    $nombre = "carlos perez";
    $email = "Carlos.Perez@correo.com";
    $peso = 64;
    $listaNombres = array("ana", "juan", "carlos perez", "maria");

    // 12. Nombre con mayúscula inicial
    echo "<h3>12. Mayúscula inicial</h3>";
    echo ucfirst($nombre) . "<br>";

    // 13. Email en minúscula
    echo "<h3>13. Email en minúscula</h3>";
    echo strtolower($email) . "<br>";

    // 14. Cuántas letras tiene el nombre
    echo "<h3>14. Cantidad de letras del nombre</h3>";
    echo strlen($nombre) . "<br>";

    // 15. Nombre del correo sin @ ni dominio (usando strstr)
    echo "<h3>15. Usuario del correo con strstr</h3>";
    $dominio = strstr($email, "@");
    $usuario = str_replace($dominio, "", $email);
    echo $usuario . "<br>";

    // 16. Reemplazar a -> @, e -> 3, i -> 1
    echo "<h3>16. Reemplazar letras</h3>";
    $cambio = str_replace(array("a", "e", "i"), array("@", "3", "1"), $nombre);
    echo $cambio . "<br>";

    // 17. Posición de @ en el email
    echo "<h3>17. Posición de @</h3>";
    echo strpos($email, "@") . "<br>";

    // 18. Raíz cuadrada del peso con sqrt
    echo "<h3>18. Raíz cuadrada del peso</h3>";
    echo sqrt($peso) . "<br>";

    // 19. Últimos 4 caracteres del nombre
    echo "<h3>19. Últimos 4 caracteres</h3>";
    echo substr($nombre, -4) . "<br>";

    // 20. Verificar si el nombre ya existe en un vector
    echo "<h3>20. Buscar nombre en vector</h3>";
    if (in_array($nombre, $listaNombres)) {
        echo "El nombre ya existe";
    } else {
        echo "El nombre no existe";
    }
    ?>
</body>
</html>