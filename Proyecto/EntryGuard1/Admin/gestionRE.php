<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../../Index.php';</script>";
    exit;
}
if (isset($_SESSION['loggedin']) && $_SESSION['tipo'] == 'user') {
    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../Index/Admin.php';</script>";
    exit;
}
include('conn.php');

// Parámetros de paginación
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$tamano_pagina = 10; 
$desplazamiento = ($pagina_actual - 1) * $tamano_pagina;

if (isset($_GET['search'])) {
	
    $searchTerm = $_GET['search'];
	
	$sql_total = "SELECT COUNT(*) AS total FROM registros WHERE Fecha LIKE '%$searchTerm%'AND Hora_Entrada IS NOT NULL AND Hora_Salida IS NOT NULL";
	$resultado_total = $conexion->query($sql_total);
	$total_registros = $resultado_total->fetch_assoc()['total'];

$total_paginas = ceil($total_registros / $tamano_pagina);
	
    $sql = "SELECT r.ID_Persona, r.Tipo_Persona, r.Fecha, r.Hora_Entrada, r.Hora_Salida, 
               e.Nombre AS Nombre_Estudiante, e.Apellido AS Apellido_Estudiante, IFNULL(e.Grado, p.Director_Grupo) AS GradoDirector,
               p.Materia, p.Nombre AS Nombre_Profesor, p.Apellido AS Apellido_Profesor
        FROM registros r
        LEFT JOIN estudiantes e ON r.ID_Persona = e.ID_Estudiante
        LEFT JOIN profesores p ON r.ID_Persona = p.ID_Profesor
            WHERE r.Fecha LIKE '%$searchTerm%'AND r.Hora_Entrada IS NOT NULL AND r.Hora_Salida IS NOT NULL
			ORDER BY r.Fecha DESC
			LIMIT $desplazamiento, $tamano_pagina";
} else {
	
$sql_total = "SELECT COUNT(*) AS total FROM registros WHERE Hora_Entrada IS NOT NULL ";
$resultado_total = $conexion->query($sql_total);
$total_registros = $resultado_total->fetch_assoc()['total'];

$total_paginas = ceil($total_registros / $tamano_pagina);

$sql = "SELECT r.ID_Persona, r.Tipo_Persona, r.Fecha, r.Hora_Entrada, r.Hora_Salida, 
               e.Nombre AS Nombre_Estudiante, e.Apellido AS Apellido_Estudiante, IFNULL(e.Grado, p.Director_Grupo) AS GradoDirector,
               p.Materia, p.Nombre AS Nombre_Profesor, p.Apellido AS Apellido_Profesor
        FROM registros r
        LEFT JOIN estudiantes e ON r.ID_Persona = e.ID_Estudiante
        LEFT JOIN profesores p ON r.ID_Persona = p.ID_Profesor
        WHERE r.Hora_Entrada IS NOT NULL
        ORDER BY r.Fecha DESC, r.Hora_Entrada DESC
        LIMIT $desplazamiento, $tamano_pagina";
}

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="icon" href="../images/cali.ico">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css"
        integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="loggedin">
	<nav class="navtop">
	<div class="logo">
        <h1>Administracion</h1>
	</div>
		<div class="nav_links">
			<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
			<a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a>
			<a href="consulta.php"><i class="fa-solid fa-magnifying-glass"></i>Consultar</a>
			<a href="gestionTA.php"><i class="fa-solid fa-database"></i> Ver LLegadas Tarde</a>
			<a href="gestionFA.php"><i class="fa-solid fa-database"></i> Ver Faltas</a>
			<a href="gestionREe.php"><i class="fa-solid fa-arrow-right-to-bracket"></i> Entradas</a>
			<a href="gestionREs.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Salidas</a>
		</div>
		<div class="desp_menu">
			<a class="menu_btn"><i class="fa-solid fa-bars"></i>Menu</a>
		</div>
    </nav>
	<div class="cont_menu">
		<div class="menu">
			<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
			<a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a>
			<a href="consulta.php"><i class="fa-solid fa-magnifying-glass"></i>Consultar</a>
			<a href="gestionTA.php"><i class="fa-solid fa-database"></i> Ver LLegadas Tarde</a>
			<a href="gestionFA.php"><i class="fa-solid fa-database"></i> Ver Faltas</a>
			<a href="gestionREe.php"><i class="fa-solid fa-arrow-right-to-bracket"></i> Entradas</a>
			<a href="gestionREs.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Salidas</a>
		</div>
	</div>
    <div class="content">
        <h1>Historial Registros</h1>
				<?php echo "<h2>Registros Totales:  <span style='font-size: inherit;color: white;padding: 1%;background-color: #000000;'>" . $total_registros . "</span></h2><br>"; ?>
        <form style="display: inline-flex; justify-content: center;" method="GET" action="">
            <label for="fecha">Seleccionar Fecha:</label>			
				<input style="margin: 1%;" type="date" id="fecha" name="search">
				<button style=" width: fit-content; margin: 1%; "type="submit"><i class="fas fa-search"></i></button>
        </form>
		<div class="mostrar">
        <table class="tabla_d_a">
    <tr>
        <th>ID</th>
        <th>Tipo Persona</th>
        <th>Nombre</th>
		<th>Apellido</th>
        <th>Grado</th>
		<th>Fecha</th>
        <th>Hora Entrada</th>
        <th>Hora Salida</th>
    </tr>
    <?php include('mostrar_registros.php'); ?>
</table>
<table class="tabla_m">
				<?php include('mostrar_registros_movil.php'); ?>
		</table>

</div>
	
    </div>
	
</body>
<script src="../js/menuu.js"></script>
</html>
