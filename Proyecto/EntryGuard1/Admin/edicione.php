<?php
if(session_id() !== ' '){
    if (!empty($conexion)) {
		if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $id = isset($_POST['id']) ? $_POST['id'] : "";
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : "";
        $apellido = isset($_POST['apellido']) ? $_POST['apellido'] : "";


        if (isset($_FILES['foto']) && !empty($_FILES['foto']['tmp_name'])) {

            $foto = file_get_contents($_FILES['foto']['tmp_name']);
			$foto_size = $_FILES['foto']['size'];
	
			$max_size = 5 * 1024 * 1024; // 5MB
			
			if ($foto_size > $max_size) {
				$mensajea = '<span style="color: red;">Error: El tamaño de la foto excede el límite permitido (5MB).</span>';
			}
        } else {
            // Si no se selecciona un nuevo archivo de imagen, establecer $foto como null
            $foto = null;
        }


        if ($tipo_persona === 'profesor') {
            $director_grupo = isset($_POST['director_grupo']) ? $_POST['director_grupo'] : "";
        } else if ($tipo_persona === 'estudiante') {
            $grado = isset($_POST['grado']) ? $_POST['grado'] : "";
        }


        if ($tipo_persona === 'profesor') {
            if ($foto !== null) {
                // Consulta para actualizar datos con foto
                $consulta_actualizar = "UPDATE profesores SET Nombre = ?, Apellido = ?, Director_Grupo = ?, Foto = ?, Materia = ? WHERE ID_Profesor = ?";
                $stmt_actualizar = $conexion->prepare($consulta_actualizar);
                $stmt_actualizar->bind_param("sssssi", $nombre, $apellido, $director_grupo, $foto, $materia, $id);
            } else {
                // Consulta para actualizar datos sin foto
                $consulta_actualizar = "UPDATE profesores SET Nombre = ?, Apellido = ?, Director_Grupo = ?, Materia = ? WHERE ID_Profesor = ?";
                $stmt_actualizar = $conexion->prepare($consulta_actualizar);
                $stmt_actualizar->bind_param("ssssi", $nombre, $apellido, $director_grupo, $materia, $id);
            }
        } else if ($tipo_persona === 'estudiante') {
            if ($foto !== null) {
                // Consulta para actualizar datos con foto
                $consulta_actualizar = "UPDATE estudiantes SET Nombre = ?, Apellido = ?, Grado = ?, Foto = ? WHERE ID_Estudiante = ?";
                $stmt_actualizar = $conexion->prepare($consulta_actualizar);
                $stmt_actualizar->bind_param("ssssi", $nombre, $apellido, $grado, $foto, $id);
            } else {
                // Consulta para actualizar datos sin foto
                $consulta_actualizar = "UPDATE estudiantes SET Nombre = ?, Apellido = ?, Grado = ? WHERE ID_Estudiante = ?";
                $stmt_actualizar = $conexion->prepare($consulta_actualizar);
                $stmt_actualizar->bind_param("sssi", $nombre, $apellido, $grado, $id);
            }
        }


        $stmt_actualizar->execute();

        echo "<script>alert('Los datos se han actualizado correctamente'); window.location.href = 'Index.php';</script>";

        $conexion->close();
		}
    } else {
        echo "<script>window.location.href = 'Index.php';</script>";
    }
} else {
    session_start();

    if (!isset($_SESSION['loggedin'])) {
        echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../../Index.php';</script>";
        exit;
    }
    if (isset($_SESSION['loggedin']) && $_SESSION['tipo'] == 'user') {
        echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../Index/Admin.php';</script>";
        exit;
    }
}
?>
