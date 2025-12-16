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

$sql = "SELECT COUNT(*) AS total_personas FROM (
    SELECT ID_Profesor AS ID_Persona, 'Profesor' AS Tipo_Persona FROM profesores
    UNION
    SELECT ID_Estudiante AS ID_Persona, 'Estudiante' AS Tipo_Persona FROM estudiantes
) AS personas
INNER JOIN registros ON personas.ID_Persona = registros.ID_Persona
WHERE registros.Hora_Salida IS NULL AND registros.Hora_Entrada IS NOT NULL";

$stmt = $conexion->prepare($sql);
$stmt->execute();

$result = $stmt->get_result();

if ($result === false) {
    die("Error en la consulta: " . $conn->error);
}

$row = $result->fetch_assoc();
$total_personas = $row['total_personas'];
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/Estilo.css">
    <link rel="icon" href="../images/cali.ico">
    <title>Consulta de Personas</title>
</head>
<div class=" BB0"></div>
<body>
    <nav class="navtop">
        <h1>Consulta de Personas</h1>
    </nav>
	<div class="block"></div>
    <div class="container">
        <p>Total de personas dentro de la institución: <?php echo $total_personas; ?></p>
        <form method="post">
            <label for="id">ID: </label>
            <input type="number" name="id" id="id" required>
            <br><br>
            <label for="tipo_persona">Tipo de Persona: </label>
            <select name="tipo_persona" id="tipo_persona">
                <option value="Estudiante">Estudiante</option>
                <option value="Profesor">Profesor</option>
            </select>
            <br><br>
			<div class="center">
            <input type="submit" name="consultar" value="Consultar">
			</div>
        </form>
        <form class="formulario" method="post" action="Index.php">
            <br><br><br>
            <button type="submit">Volver</button>
        </form>
        <?php include('mostrar_consultap.php'); ?>
    </div>
</body>

</html>
