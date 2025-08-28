<?php

$nombre = $apellido = $fecha = $correo = $telefono = "";
$registro_exitoso = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST["nombre"]);
    $apellido = htmlspecialchars($_POST["apellido"]);
    $fecha = htmlspecialchars($_POST["fecha"]);
    $correo = htmlspecialchars($_POST["correo"]);
    $telefono = htmlspecialchars($_POST["telefono"]);
    $registro_exitoso = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Registro de Usuario</h2>
        <form method="post" action="">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" required>

            <label for="apellido">Apellido:</label>
            <input type="text" name="apellido" id="apellido" required>

            <label for="fecha">Fecha de Nacimiento:</label>
            <input type="date" name="fecha" id="fecha" required>

            <label for="correo">Correo Electrónico:</label>
            <input type="email" name="correo" id="correo" required>

            <label for="telefono">Teléfono:</label>
            <input type="text" name="telefono" id="telefono" required>

            <input type="submit" value="Registrar">
        </form>

        <?php if ($registro_exitoso): ?>
            <div class="resultado">
                <h3>Datos Registrados:</h3>
                <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
                <p><strong>Apellido:</strong> <?php echo $apellido; ?></p>
                <p><strong>Fecha de Nacimiento:</strong> <?php echo $fecha; ?></p>
                <p><strong>Correo Electrónico:</strong> <?php echo $correo; ?></p>
                <p><strong>Teléfono:</strong> <?php echo $telefono; ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>