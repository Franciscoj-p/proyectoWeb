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

if ($_SERVER['REQUEST_METHOD'] == 'GET' && !empty($_GET)) {
    $id_persona = $_GET['id'];

    $consulta_existencia = "
        SELECT 'estudiantes' AS Tabla FROM estudiantes WHERE ID_Estudiante = ? 
        UNION 
        SELECT 'profesores' AS Tabla FROM profesores WHERE ID_Profesor = ?";
        
    $stmt_existencia = $conexion->prepare($consulta_existencia);
    $stmt_existencia->bind_param("ii", $id_persona, $id_persona);
    $stmt_existencia->execute();
    $stmt_existencia->store_result();
    
    if ($stmt_existencia->num_rows > 0) {
        $stmt_existencia->bind_result($tabla);
        $stmt_existencia->fetch();
        
        $columna_id = ($tabla == "estudiantes") ? "ID_Estudiante" : "ID_Profesor";
        $grado = ($tabla == "estudiantes") ? "Grado" : "Director_Grupo";
        $tipo = ($tabla == "estudiantes") ? "Estudiante" : "Profesor";
        
        $stmt = $conexion->prepare("DELETE FROM $tabla WHERE $columna_id = ?");
        $stmt->bind_param('i', $id_persona);

        if ($stmt->execute()) {
            $consulta_existenciaR = "SELECT * FROM registros WHERE ID_Persona = ?";
            $stmt_existenciaR = $conexion->prepare($consulta_existenciaR);
            $stmt_existenciaR->bind_param("i", $id_persona);
            $stmt_existenciaR->execute();
            $stmt_existenciaR->store_result();
            
            if ($stmt_existenciaR->num_rows > 0) {
                $stmtR = $conexion->prepare("DELETE FROM registros WHERE ID_Persona = ?");
                $stmtR->bind_param('i', $id_persona);
                
                if ($stmtR->execute()) {
                    echo '<script>alert("Eliminado con éxito."); window.history.back();</script>';
                } else {
                    echo '<script>alert("Usuario eliminado. Error al eliminar los registros del usuario."); window.history.back();</script>';
                }
            } else {
                echo '<script>alert("Eliminado con éxito."); window.history.back();</script>';
            }
        } else {
            echo '<script>alert("Error al eliminar."); window.history.back();</script>';
        }

        $stmt->close();
        $stmt_existencia->close();
		$stmt_existenciaR->close();
    }
} else{
	echo "<script>window.location.href = 'Index.php';</script>";
}
?>
