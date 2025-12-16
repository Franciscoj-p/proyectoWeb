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
    $materia = $_POST['materia'];
    $director_grupo = $_POST['director_grupo'];
    $id = $_POST['id'];
	$foto = file_get_contents($_FILES['foto']['tmp_name']);
	$foto_size = $_FILES['foto']['size'];
	
	$max_size = 5 * 1024 * 1024; // 5MB

	if ($foto_size > $max_size) {
		$mensajea = '<span style="color: red;">Error: El tamaño de la foto excede el límite permitido (5MB).</span>';
	} else {
	
	$consulta_existencia = "SELECT ID_Profesor FROM profesores WHERE ID_Profesor = ?";
    $stmt_existencia = $conexion->prepare($consulta_existencia);
    $stmt_existencia->bind_param("i", $id);
    $stmt_existencia->execute();
    $stmt_existencia->store_result();

    if ($stmt_existencia->num_rows > 0) {
		$mensajea = '<span style="color: darkgreen;">Error: El ID proporcionado ya existe.</span>' . $stmt->error;
	} else {
    $stmt = $conexion->prepare("INSERT INTO profesores (Nombre, Apellido, Materia, Director_Grupo, ID_Profesor, Foto) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssssis', $nombre, $apellido, $materia, $director_grupo, $id, $foto);

    if ($stmt->execute()) {
        $mensajea = '<span style="color: darkgreen;">Profesor agregado correctamente.</span>';
    } else {
        $mensajea = '<span style="color: darkgreen;">Error al agregar el profesor.</span>' . $stmt->error;
    }

	}
	$stmt->close();
	$stmt_existencia->close();
    
}
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['eliminar'])) {
    $id	= $_POST['id_profesor'];

	$consulta_existencia = "SELECT ID_Profesor FROM profesores WHERE ID_Profesor = ?";
    $stmt_existencia = $conexion->prepare($consulta_existencia);
    $stmt_existencia->bind_param("i", $id);
    $stmt_existencia->execute();
    $stmt_existencia->store_result();

    if ($stmt_existencia->num_rows > 0) {
		$stmt = $conexion->prepare("DELETE FROM profesores WHERE ID_Profesor = ?");
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        $mensajea = '<span style="color: darkgreen;">Profesor eliminado correctamente.</span>';
    } else {
        $mensajea = '<span style="color: darkgreen;">Error al eliminar el profesor.</span>' . $stmt->error;
    }

    
	} else {
		$mensajea = '<span style="color: darkgreen;">Error: El ID proporcionado no existe.</span>' . $stmt->error;
	}
		$stmt->close();
		$stmt_existencia->close();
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="loggedin">
	<nav class="navtop">
	<div class="logo">
        <h1>Administracion</h1>
	</div>
		<div class="nav_links">
			<a href="gestionPR.php"><i class="fa-solid fa-address-book"></i> Mostrar Base de Datos</a>
		</div>
		<div class="desp_menu">
			<a class="menu_btn"><i class="fa-solid fa-bars"></i>Menu</a>
		</div>
    </nav>
	<div class="cont_menu">
		<div class="menu">
			<a href="gestionPR.php"><i class="fa-solid fa-address-book"></i> Mostrar Base de Datos</a>
		</div>
	</div>
	<div class="content">
		<div class="gestionbd">
			<div>
				<h2>AGREGAR UN PROFESOR</h2>
					<form method="post" action="" enctype="multipart/form-data">
						<label for="nombre">Nombre:</label>
							<input type="text" name="nombre" pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios" required>
						<br><br>
						<label for="apellido">Apellido:</label>
							<input type="text" name="apellido" pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios" required>
						<br><br>
						<label for="materia">Materia:</label>
							<input type="text" name="materia" pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios" required>
						<br><br>
						<label for="director_grupo">Director de Grupo:</label>
							<input type="text" name="director_grupo" pattern="\d{1,2}-\d{1}" >
						<br><br>
						<label for="id">ID:</label>
							<input type="number" name="id"  pattern="[0-9]+" title="Solo se permiten números" required>
						<br><br>
						<label for="foto">Foto:</label>
							<input type="file" name="foto" accept="image/jpeg" title="Formato jpeg"  required><br>
						<input type="submit" name="agregar" value="Agregar Profesor">
					</form>
					<?php
						if (isset($mensajea)) {
							echo "<p style='font-weight: bold;'>$mensajea</p>";
											}
					?>
			</div>
			<div>
				<h2>ELIMINAR UN PROFESOR</h2>
					<form method="post" action="">
						<label for="id_profesor">ID del Profesor a eliminar:</label>
							<input type="number" name="id_profesor" required>
						<br><br>
						<input type="submit" name="eliminar" value="Eliminar Profesor">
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

