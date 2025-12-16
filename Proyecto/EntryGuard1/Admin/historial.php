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

$nombre_base_datos = $conexion->real_escape_string($database);
$archivos_registros = glob("../Registros/Registro_*.sql");

if (isset($_GET['archivo'])) {
    $archivo_seleccionado = $_GET['archivo'];
    $archivo_path = "../Registros/$archivo_seleccionado";

    $query = "SHOW DATABASES LIKE '$archivo_seleccionado'";
    $result = $conexion->query($query);

    if ($result->num_rows == 0) {
        // La base de datos no existe en el servidor
        // Crear la base de datos
        $sql_create_db = "CREATE DATABASE IF NOT EXISTS $archivo_seleccionado";
        if ($conexion->query($sql_create_db) === TRUE) {
            // Si se creó la base de datos, importar los datos
			$mysql_command = "C:/xampp/mysql/bin/mysql";
            $import_command = "$mysql_command -u $username --password= $archivo_seleccionado < $archivo_path.sql";
            $outputi = shell_exec($import_command);
            if ($outputi === null) {
                // Si se importó bien, cambiar la conexión
                $file_content = "<?php
\$host = '$host';
\$username = '$username';
\$password = '$password';
\$database = '$archivo_seleccionado';

\$conexion = new mysqli(\$host, \$username, \$password, \$database);

if (\$conexion->connect_error) {
    die('Error de conexión: ' . \$conexion->connect_error);
}";

                if (file_put_contents('conn.php', $file_content)) {
                    echo "<script>alert('Base de datos seleccionada: {$_GET['archivo']}'); window.location.href = 'Index.php';</script>";
                } else {
                    echo '<script>alert("Error al actualizar el archivo de conexión"); window.location.href = "Index.php";</script>';
                }
            } else {
                echo '<script>alert("Error al importar la base de datos"); window.location.href = "Index.php";</script>';
            }
        } else {
            echo '<script>alert("Error al crear la base de datos"); window.location.href = "Index.php";</script>';
        }
    } else {
        // La base de datos ya existe en el servidor
        $file_content = "<?php
\$host = '$host';
\$username = '$username';
\$password = '$password';
\$database = '$archivo_seleccionado';

\$conexion = new mysqli(\$host, \$username, \$password, \$database);

if (\$conexion->connect_error) {
    die('Error de conexión: ' . \$conexion->connect_error);
}";

        if (file_put_contents('conn.php', $file_content)) {
            echo "<script>alert('Base de datos seleccionada: {$_GET['archivo']}'); window.location.href = 'Index.php';</script>";
        } else {
            echo '<script>alert("Error al actualizar el archivo de conexión"); window.location.href = "Index.php";</script>';
        }
    }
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
        <h1>Historial de Bases de Datos</h1>
		<div style="justify-content: space-evenly;">
		<div style="text-align: center;">
		<h2>Registros Disponibles:</h2>
    <ul>
        <?php foreach($archivos_registros as $archivo) {
            $nombre_archivo = basename($archivo, ".sql");
			$ruta = "../Registros/$archivo";
            echo "<li><a href='" . $ruta . "' download>$nombre_archivo</a></li>";
        }?>
    </ul>
	</div>
	<div style="text-align: center;">
		<h2>Base de Datos Actual:</h2>
        <?php
            echo $nombre_base_datos;
        ?>
	</div>
	<div style="text-align: center;">
	 <h2>Seleccionar Base de Datos</h2>
    <form style="display: inline-block;" method="get" action="">
        <select name="archivo">
            <?php foreach($archivos_registros as $archivo) {
                $nombre_archivo = basename($archivo, ".sql");
                echo "<option value='$nombre_archivo'>$nombre_archivo</option>";
            }?>
        </select>
        <button  onclick="return confirm('¿Estás seguro de seleccionar esta base de datos?\nEsto cargara los registros del año al que corresponda')" style=" width: fit-content; "type="submit"><i class="fa-solid fa-square-check"></i></button>
    </form>
	</div>
	</div>
    </div>
</body>
<script src="../js/menuu.js"></script>
</html>
