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

$response = array(); 

if ($_SERVER["REQUEST_METHOD"] == "POST" AND isset($_POST['registro_id'])) {
    $registro_id = $_POST['registro_id'];
    $columna = $_POST['columna'];
    $valor = $_POST['valor'];

	$columna2 = ($columna == "Llegada") ? "excusaL" : "excusaS";

    $target_directory = "../Archivos/";
    $target_file = $target_directory . basename($_FILES["excusa"]["name"]);
    $uploadOk = 1;
    $file_type = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    if (file_exists($target_file)) {
        $response['error'] = "El archivo ya existe.";
        $uploadOk = 0;
    }

    if($file_type != "pdf") {
        $response['error'] = "Solo se permiten archivos PDF.";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $response['error'] = "El archivo no se subió.";
    } else {
        if (move_uploaded_file($_FILES["excusa"]["tmp_name"], $target_file)) {
            $response['success'] = "El archivo ". htmlspecialchars( basename( $_FILES["excusa"]["name"])). " ha sido subido.";
        } else {
            $response['error'] = "Error al subir el archivo.";
        }
    }
	
	$sql_existencia = "SELECT ID_Registro FROM registros WHERE ID_Registro = ?";
	$stmt_existencia = $conexion->prepare($sql_existencia);
    $stmt_existencia->bind_param("i", $registro_id);
    $stmt_existencia->execute();
    $stmt_existencia->store_result();

    if ($stmt_existencia->num_rows > 0) {
		$sql = "UPDATE registros SET $columna = ?, $columna2 = ? WHERE ID_Registro = ?";
    
    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("ssi", $valor, $target_file, $registro_id);
        
        if ($stmt->execute()) {
            $response['success'] = "Estado actualizado correctamente.";
        } else {
            $response['error'] = "Error al actualizar el estado: " . $conexion->error;
        }

        $stmt->close();
    } else {
        $response['error'] = "Error en la preparación de la consulta: " . $conexion->error;
    }
		}else{
			$response['error'] = "El ID proporcionado no existe.";
		}
    
} else{
	echo "<script>window.location.href = 'Index.php';</script>";
}
echo json_encode($response);
?>
