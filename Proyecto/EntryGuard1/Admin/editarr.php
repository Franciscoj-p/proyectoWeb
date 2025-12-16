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
        <a href="consulta.php"><i class="fa-solid fa-magnifying-glass"></i>Consultar</a>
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
	</div>
	</div>
    <div class="content">
        <h1>Modificar Registro</h1>
        <h2>Registro: </h2>
		<div class="mostrar">
        <table class="tabla_d_a">
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Hora Entrada</th>
                <th>Hora Salida</th>
                <th>Llegada</th>
                <th>Salida</th>
                <th>Excusa Llegada</th>
                <th>Excusa Salida</th>
            </tr>
			<?php include('mostrar_editarr.php'); ?>
        </table>
		<table class="tabla_m">
					<?php include('mostrar_editarr_movil.php'); ?>
		</table>
		</div>
        <div style="align-items: center; flex-direction: column;">
            <h2>Modificar:</h2><br>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_registro" value="<?php echo $id_registro; ?>">
                <label for="llegada">Llegada:</label>
                <select name="llegada">
                    <option value="Tarde">Tarde</option>
                    <option value="Antes">Antes</option>
					<option value="Falta">Falta</option>
                    <option value="Excusa">Excusa</option>
                </select><br>
                <label for="salida">Salida:</label>
                <select name="salida">
                    <option value="Tarde">Tarde</option>
                    <option value="Antes">Antes</option>
					<option value="Falta">Falta</option>
                    <option value="Excusa">Excusa</option>
                </select><br>
                <label for="excusaL">Excusa Llegada:</label>
                <input type="file" name="excusaL" accept=".pdf" maxlength="5000000"><br>             
                <label for="excusaS">Excusa Salida:</label>
                <input type="file" name="excusaS" accept=".pdf" maxlength="5000000"><br>
                <button type="submit">Guardar Cambios</button>
            </form>
            <?php include('edicionr.php'); ?>
        </div>
    </div>
</body>
<script src="../js/menuu.js"></script>
</html>
