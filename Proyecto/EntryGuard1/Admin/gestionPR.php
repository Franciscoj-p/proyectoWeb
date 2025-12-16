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
			<a href="gestionES.php"><i class="fa-solid fa-address-book"></i> Tabla Estudiantes</a>
			<a href="gestionBDPR.php"><i class="fa-solid fa-database"></i> Gestionar Base de datos</a>
		</div>
		<div class="desp_menu">
			<a class="menu_btn"><i class="fa-solid fa-bars"></i>Menu</a>
		</div>
    </nav>
	<div class="cont_menu">
		<div class="menu">
			<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
			<a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a>
			<a href="gestionES.php"><i class="fa-solid fa-address-book"></i> Tabla Estudiantes</a>
			<a href="gestionBDPR.php"><i class="fa-solid fa-database"></i> Gestionar Base de datos</a>
		</div>
	</div>
    <div class="content">
        <h1>Base de Datos</h1>
        <h2>Listado de Profesores</h2>
        <form style="display: inline-flex; justify-content: center;" method="GET" action="">
            <input style="margin: 1%;" type="text" id="search" name="search" placeholder="Ingrese materia o apellido">
			<button style=" width: fit-content; margin: 1%; "type="submit"><i class="fas fa-search"></i></button>
        </form>
		<div class="mostrar">
        <table class="tabla_d_a">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Materia</th>
                <th>Grado</th>
				<th colspan="2">Acciones</th>
            </tr>
            <?php include('mostrar_profesores.php'); ?>
        </table>
		<table class="tabla_m">
					<?php include('mostrar_profesores_movil.php'); ?>
		</table>
		</div>
    </div>
</body>
<script src="../js/menuu.js"></script>
</html>
