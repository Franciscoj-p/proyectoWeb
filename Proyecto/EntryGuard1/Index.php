<?php
session_start();

if ($_SESSION['tipo'] == 'admin') {
    echo "<script>alert('Para salir debes cerrar sesion.'); window.location.href = 'Admin/index.php';</script>";
    exit;
}
if (!isset($_SESSION['loggedin'])) {
    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureGuard</title>
	<link rel="icon" href="images/cali.ico">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Reem+Kufi+Fun:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/stylee.css">
</head>
<body>
    <section class="video-background" id="inicio">
	<video autoplay muted loop id="background-video">
            <source src="../images/fondo.mp4" type="video/mp4">
        </video>
        <header>
		<a href="Index/Index.php">
            <h1>EntryGuard</h1>
		</a>
        </header>
    </section>
</body> 	
</html>