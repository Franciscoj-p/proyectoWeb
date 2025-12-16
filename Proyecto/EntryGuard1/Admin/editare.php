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

    if(isset($_GET['id'])) {
        $id_persona = $_GET['id'];

        $consulta_tipo = "SELECT 'profesor' AS Tipo FROM profesores WHERE ID_Profesor = ? 
                        UNION 
                        SELECT 'estudiante' AS Tipo FROM estudiantes WHERE ID_Estudiante = ?";
		$stmt_tipo = $conexion->prepare($consulta_tipo);
		$stmt_tipo->bind_param("ii", $id_persona, $id_persona);
		$stmt_tipo->execute();
		$resultado_tipo = $stmt_tipo->get_result();

    if($resultado_tipo->num_rows === 1) {
        $fila_tipo = $resultado_tipo->fetch_assoc();
        $tipo_persona = $fila_tipo['Tipo'];

        // Dependiendo del tipo de persona, ejecutar la consulta correspondiente
        if ($tipo_persona === 'profesor') {
            $consulta_persona = "SELECT Nombre, Apellido, Director_Grupo, Foto, Materia FROM profesores WHERE ID_Profesor = ?";
        } else if ($tipo_persona === 'estudiante') {
            $consulta_persona = "SELECT Nombre, Apellido, Grado, Foto FROM estudiantes WHERE ID_Estudiante = ?";
        }

        $stmt_persona = $conexion->prepare($consulta_persona);
        $stmt_persona->bind_param("i", $id_persona);
        $stmt_persona->execute();
        $resultado_persona = $stmt_persona->get_result();

        if($resultado_persona->num_rows === 1) {
            $fila_persona = $resultado_persona->fetch_assoc();
            // Aquí puedes acceder a los datos de la persona según el tipo
        } else {
            echo "No se encontró ningún registro con el ID proporcionado.";
        }
    } else {
        echo "No se encontró ningún registro con el ID proporcionado.";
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
        <h1>Modificar Datos</h1>
        <div style="justify-content: center;">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $id_persona; ?>">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo $fila_persona['Nombre']; ?>" pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios" required><br>
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" value="<?php echo $fila_persona['Apellido']; ?>" pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios" required><br>
                <?php if($tipo_persona === 'estudiante') { ?>
                    <label for="grado">Grado:</label>
                    <input type="text" id="grado" name="grado" value="<?php echo $fila_persona['Grado']; ?>" pattern="\d{1,2}-\d{1,2}" required><br>
                <?php } else { ?>
                    <label for="director_grupo">Director de Grupo:</label>
					<?php  $director_grupo = isset($fila_persona['Director_Grupo']) ? $fila_persona['Director_Grupo'] : '';
							$placeholder = empty($director_grupo) ? 'No hay grado' : ''; ?>
                    <input type="text" id="director_grupo" name="director_grupo" value="<?php echo $director_grupo ?>" placeholder="<?php echo $placeholder; ?>"><br>
</body>
					<label for="materia">Materia:</label>
                    <input type="text" id="materia" name="materia" value="<?php echo $fila_persona['Materia']; ?>" pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios" required><br>
                <?php } ?>
                <label for="foto">Foto:</label>
                <input type="file" name="foto" id="fotoInput" disabled><br>
                <?php if (isset($fila_persona['Foto'])): ?>
                    <label>Imagen actual:</label><br>
                    <img style="width: 30%;" src="data:image/jpeg;base64,<?php echo base64_encode($fila_persona['Foto']); ?>" alt="Foto actual" >
                    <a href="data:image/jpeg;base64,<?php echo base64_encode($fila_persona['Foto']); ?>" download>Descargar imagen</a>
					<button style="width: fit-content;" type="button" onclick="toggleFoto()">Cambiar foto</button><br>
                <?php endif; ?><br>
                <button type="submit">Guardar Cambios</button>
            </form>
            <?php include('edicione.php'); ?>
        </div>
    </div>
</body>
<script src="../js/menuu.js"></script>
<script>
function toggleFoto() {
    var fotoInput = document.getElementById('fotoInput');
    if (fotoInput.disabled) {
        fotoInput.removeAttribute('disabled');
        fotoInput.setAttribute('required', true);
    } else {
        fotoInput.setAttribute('disabled', true);
        fotoInput.removeAttribute('required');
    }
}

</script>

</html>
