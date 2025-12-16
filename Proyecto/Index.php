<?php
session_start();
$_SESSION = array();
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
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
            <source src="images/fondo.mp4" type="video/mp4">
        </video>
        <header>
		<a href="Loginn/">
            <h1>SecureGuard</h1>
		</a>
        </header>
    </section>
	<footer id="footer">
		<a class="aa" href="Qn.html" >¿Quienes Somos?</a>
    </footer>
</body> 	
</html>