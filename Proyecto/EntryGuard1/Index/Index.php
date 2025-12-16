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
	 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" 
	 integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" 
	 crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Bienvenido</title>
</head>
<div class=" BB0"></div>

<body>
		<nav class="s">
            <ul>
                <li><i class="fas fa-sign-out-alt"></i>   <a href="cerrar_sesion.php">Salir</a></li>
            </ul>
        </nav>
		<div class="block"></div>
		
	<div class="containerA">
    <form class="formulario" method="post" action="formulario_entrada.php">
        <button type="submit">Registrar Entrada</button>
    </form><br>
    <form class="formulario" method="post" action="formulario_salida.php">
        <button type="submit">Registrar Salida</button>
    </form><br>
    <form class="formulario" method="post" action="formulario_.php">
        <button type="submit">Mas Opciones</button>
    </form>        
	</div>
</body>
</html>