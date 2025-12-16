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
			<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i>Cerrar Sesión</a>
			<a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a> 
		</div>
		<div class="desp_menu">
			<a class="menu_btn"><i class="fa-solid fa-bars"></i>Menu</a>
		</div>
    </nav>
	<div class="cont_menu">
		<div class="menu">
			<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i>Cerrar Sesión</a>
			<a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a> 
		</div>
	</div>
    <div class="content">
        <h1>Nuevo Administrador</h1>
		<div style=" align-items: center; flex-direction: column;">
         <div class="container" style="justify-content: center;">
        <form class="login" style="display: inline; " action="p_registro.php" method="post">
            <label for="username">
                <i class="fas fa-user"></i>
            </label>
            <input type="text" name="username"
            placeholder="Usuario" id="username" required>
			<div id="a">
			<br>
			</div>
            <label for="password">
                <i class="fas fa-lock"></i>
            </label>
            <input type="password" name="password"
            placeholder="Contraseña" id="password" required>
			<div class="center">
            <input type="submit" value="Registrar">
			</div>
        </form>
		</div>
	</div>
    </div>
</body>
<script src="../js/menuu.js"></script>
</html>
