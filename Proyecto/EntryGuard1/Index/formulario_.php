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
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/Estilo.css">
    <link rel="icon" href="../images/cali.ico">
    <title>Bienvenido</title>
</head>
<div class=" BB0"></div>
<body>
<div class="block"></div>
	<div class="containerA">
    <form class="formulario" method="post" action="formulario_consultap.php">
        <button type="submit">Buscar personas dentro</button>
    </form><br>
    <form class="formulario" method="post" action="formulario_asistencia.php">
        <button type="submit">Ver asistencia</button>
    </form><br>
    <form class="formulario" method="post" action="admin.php">
        <button type="submit">Administar</button>
    </form>       
	</form><br>
    <form class="formulario" method="post" action="Index.php">
        <button type="submit">Atras</button>
    </form>       	
	</div>
</body>
</html>