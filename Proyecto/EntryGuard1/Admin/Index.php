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
		<a href="gestionES.php"><i class="fa-solid fa-address-book"></i> Tabla Estudiantes</a>
		<a href="gestionPR.php"><i class="fa-solid fa-address-book"></i> Tabla Profesores</a>		
		<a href="gestionRE.php"><i class="fa-solid fa-database"></i> Registros</a>
		<a href="consulta.php"><i class="fa-solid fa-magnifying-glass"></i> Consultar</a>
		</div>
		<div class="desp_menu">
		<a class="menu_btn"><i class="fa-solid fa-bars"></i>Menu</a>
		</div>
    </nav>
	<div class="cont_menu">
	<div class="menu">
		<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
		<a href="gestionES.php"><i class="fa-solid fa-address-book"></i> Tabla Estudiantes</a>
		<a href="gestionPR.php"><i class="fa-solid fa-address-book"></i> Tabla Profesores</a>		
		<a href="gestionRE.php"><i class="fa-solid fa-database"></i> Registros</a>
		<a href="consulta.php"><i class="fa-solid fa-magnifying-glass"></i> Consultar</a>
	</div>
	</div>
    <div class="content">
        <h2>Página de Inicio</h2>
        <p>Hola de nuevo, <?= $_SESSION['name'] ?> !!!<br><br>
		<a href="registro.php">Registrar nuevo administrador</a><br><br>
		<a href="archivo.php" onclick="return confirm('¿Estás seguro de archivar registros?\nEsto creara una nueva base de datos y archivara la actual')">Archivar registros</a><br><br>
		<a href="historial.php">Historial registros anuales</a></p>
    </div>
</body>
<script src="../js/menuu.js"></script>
</html>