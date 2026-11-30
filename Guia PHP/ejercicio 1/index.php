<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Empleado</title>
</head>
<body>
    <h2>Formulario de Empleado</h2>
    <form action="procesardatos.php" method="post">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Sueldo:</label><br>
        <input type="number" step="0.01" name="sueldo" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Fecha de nacimiento:</label><br>
        <input type="date" name="fecha_nacimiento" required><br><br>

        <label>Peso (kg):</label><br>
        <input type="number" step="0.1" name="peso" required><br><br>

        <label>Altura (m):</label><br>
        <input type="number" step="0.01" name="altura" required><br><br>

        <input type="submit" value="Enviar datos">
    </form>
</body>
</html>