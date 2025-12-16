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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar'])) {
	
    $nombre = $_POST['nombre'];
	$apellido = $_POST['apellido'];
	$grado = $_POST['grado'];
	$id = $_POST['id'];
	$foto_tmp_name = $_FILES['foto']['tmp_name'];
	$foto_size = $_FILES['foto']['size'];

	$max_size = 5 * 1024 * 1024; // 5MB

	if ($foto_size > $max_size) {
		$mensajea = '<span style="color: red;">Error: El tamaño de la foto excede el límite permitido (5MB).</span>';
	} else {
		$foto = file_get_contents($foto_tmp_name);

		$consulta_existencia = "SELECT ID_Estudiante FROM estudiantes WHERE ID_Estudiante = ?";
		$stmt_existencia = $conexion->prepare($consulta_existencia);
		$stmt_existencia->bind_param("i", $id);
		$stmt_existencia->execute();
		$stmt_existencia->store_result();

		if ($stmt_existencia->num_rows > 0) {
			$mensajea = '<span style="color: red;">Error: El ID proporcionado ya existe.</span>';
		} else {
			$stmt = $conexion->prepare("INSERT INTO estudiantes (Nombre, Apellido, Grado, ID_Estudiante, Foto) VALUES (?, ?, ?, ?, ?)");
			$stmt->bind_param('sssis', $nombre, $apellido, $grado, $id, $foto);

			if ($stmt->execute()) {
				$mensajea = '<span style="color: darkgreen;">Estudiante agregado correctamente.</span>';
			} else {
				$mensajea = '<span style="color: red;">Error al agregar el estudiante.</span>' . $stmt->error;
			}
			$stmt->close();
		}
}

}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['eliminar'])) {
	
	$id = $_POST['id_estudiante'];
	
	$consulta_existencia = "SELECT ID_Estudiante FROM estudiantes WHERE ID_Estudiante = ?";
    $stmt_existencia = $conexion->prepare($consulta_existencia);
    $stmt_existencia->bind_param("i", $id);
    $stmt_existencia->execute();
    $stmt_existencia->store_result();

    if ($stmt_existencia->num_rows > 0) {
		
    $stmt = $conexion->prepare("DELETE FROM estudiantes WHERE ID_Estudiante = ?");
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        $mensajea = '<span style="color: darkgreen;">Estudiante eliminado correctamente.</span>';
    } else {
        $mensajea = '<span style="color: darkgreen;">Error al eliminar el estudiante.</span>' . $stmt->error;
    }

    $stmt->close();
	} else{
		$mensajea = '<span style="color: darkgreen;">Error: El ID proporcionado no existe.</span>' . $stmt->error;
	}
	
    
}

$conexion->close();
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
			<a href="gestionES.php"><i class="fa-solid fa-address-book"></i> Mostrar Base de Datos</a>
		</div>
		<div class="desp_menu">
			<a class="menu_btn"><i class="fa-solid fa-bars"></i>Menu</a>
		</div>
    </nav>
	<div class="cont_menu">
		<div class="menu">
			<a href="gestionES.php"><i class="fa-solid fa-address-book"></i> Mostrar Base de Datos</a>
		</div>
	</div>
    <div class="content">
		<div class="gestionbd">
			<div>
				<h2>AGREGAR UN ESTUDIANTE</h2>
					<form method="post" action="" enctype="multipart/form-data">
						<label for="nombre">Nombre:</label>
							<input type="text" name="nombre" pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios" required>
						<br><br>
						<label for="apellido">Apellido:</label>
							<input type="text" name="apellido" pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios" required>
						<br><br>
						<label for="grado">Grado:</label>
							<input type="text" name="grado" pattern="\d{1,2}-\d{1,2}" required>
						<br><br>
						<label for="id">Id:</label>
							<input type="number" name="id" pattern="[0-9]+" title="Solo se permiten números" required>
						<br><br>
						<label for="foto">Foto:</label>
							<input type="file" name="foto" accept="image/jpeg" title="Formato jpeg" required><br>
						<input type="submit" name="agregar" value="Agregar Estudiante">
						</form>
					
					<?php
    if (isset($mensajea)) {
        echo "<p style='font-weight: bold;'>$mensajea</p>";
    }
    ?>
			</div>
			<div>
				<h2>ELIMINAR UN ESTUDIANTE</h2>
					<form method="post" action="">
						<label for="id_estudiante">ID del Estudiante a eliminar:</label>
							<input type="number" name="id_estudiante" required>
						<br><br>
							<input type="submit" name="eliminar" value="Eliminar Registro">
					</form>
					<?php
    if (isset($mensaje)) {
        echo "<p style='font-weight: bold;'>$mensaje</p>";
    }
    ?>
			</div>
		</div>
	</div>
</body>
<script src="../js/menuu.js"></script>
</html>
