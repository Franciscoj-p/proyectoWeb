<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['tipo'] == 'admin') {
    echo "<script>alert('Para salir debes cerrar sesion.'); window.location.href = '../Admin/Index.php';</script>";
    exit;
}
if (!isset($_SESSION['loggedin'])) {

    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../../index.php';</script>";
    exit;
}
    include('conn.php');
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/Estilo.css">
    <link rel="icon" href="../images/cali.ico">
    <title>Buscar asistencia</title>
</head>
<div class=" BB0"></div>
<body>
    <nav class="navtop">
        <h1>Busqueda de Asistencia</h1>
    </nav>
	<div class="block"></div>
	<div class="container">
    <form method="post">
        <label for="id_">ID: </label>
        <input type="number" name="id" id="id_" required>
        <br><br>
        <label for="tipo_persona_">Tipo de Persona: </label>
        <select name="tipo_persona" id="tipo_persona_">
            <option value="Estudiante">Estudiante</option>
            <option value="Profesor">Profesor</option>
        </select>
        <br><br>
        <label for="fecha">Seleccione una fecha:</label>
        <input type="date" id="fecha" name="fecha">
        <br><br>
		<div class="center">
        <input type="submit" value="Buscar">
		</div>
    </form>
    <form class="formulario" method="post" action="Index.php">
        <br><br><br>
        <button type="submit">Volver</button>
    </form>
		<?php include('mostrar_asistencia.php'); ?>
	</div>
</body>
</html>

