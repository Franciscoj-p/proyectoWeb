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
if (preg_match('/Registro_(\d{4})/', $nombre_base_datos, $matches)) {
    $año_actual = $matches[1];
}
$año_siguiente = $año_actual + 1;
$export_file = "../Registros/$database.sql";
$mysqldump_command = "C:/xampp/mysql/bin/mysqldump";
$mysql_command = "C:/xampp/mysql/bin/mysql";
$messages = '';
$new_database = "Registro_".$año_siguiente;

$existing_file = "../Registros/$new_database.sql";
if (file_exists($existing_file)) {
    $messages .= "<span style='color: red;'>Ya existe un archivo con el nombre de la nueva base de datos en la carpeta Registros.</span>\n";
} else {

// Crear nueva BD con el nombre del año siguiente
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $new_database";
if ($conexion->query($sql_create_db) === TRUE) {
    $messages .= "<span style='color: darkgreen;'>Nueva base de datos creada correctamente.</span>\n";
		$export_file2 = "../Registros/$new_database.sql";
} else {
    $messages .= "<span style='color: red;'>Error al crear la nueva base de datos: " . $conexion->error . "</span>\n";
}	
	
// Exportar BD actual
$export_command = "$mysqldump_command -u $username --password= $database > $export_file";
$outpute = shell_exec($export_command);
if ($outpute === null) {
    $messages .= "<span style='color: darkgreen;'>Base de datos exportada correctamente.</span>\n";
} else {
    $messages .= "<span style='color: red;'>Error al exportar la base de datos: $output</span>\n";
}

// Importar la estructura base a la nueva BD
$script_path = '../Registros/base.sql';
$import_command = "$mysql_command -u $username --password= $new_database < $script_path";
$outputi = shell_exec($import_command);
if ($outputi === null) {
    $messages .= "<span style='color: darkgreen;'>Estructura de base de datos importada correctamente.</span>\n";
} else {
    $messages .= "<span style='color: red;'>Error al importar la estructura de base de datos: $output</span>\n";
}

// Exportar BD nueva 
$export_command = "$mysqldump_command -u $username --password= $new_database > $export_file2";
$outpute = shell_exec($export_command);
if ($outpute === null) {
    $messages .= "<span style='color: darkgreen;'>Nueva base de datos exportada correctamente.</span>\n";
} else {
    $messages .= "<span style='color: red;'>Error al exportar la nueva base de datos: $output</span>\n";
}

// Actualizar conn.php 
$file_content = "<?php
\$host = '$host';
\$username = '$username';
\$password = '$password';
\$database = '$new_database';

\$conexion = new mysqli(\$host, \$username, \$password, \$database);

if (\$conexion->connect_error) {
    die('Error de conexión: ' . \$conexion->connect_error);
}";
if (file_put_contents('conn.php', $file_content)) {
    $messages .= "<span style='color: darkgreen;'>Archivo de configuración actualizado correctamente.</span>\n";
} else {
    $messages .= "<span style='color: red;'>Error al actualizar el archivo de configuración.</span>\n";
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
		<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        <a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a>
		</div>
		<div class="desp_menu">
		<a class="menu_btn"><i class="fa-solid fa-bars"></i>Menu</a>
		</div>
    </nav>
	<div class="cont_menu">
	<div class="menu">
		<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        <a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a>
	</div>
	</div>
    <div class="content" style="font-weight: bold;">
        <h2>Resultados de operacion:</h2>
        <?php echo nl2br($messages); ?>
    </div>
</body>

</html>
