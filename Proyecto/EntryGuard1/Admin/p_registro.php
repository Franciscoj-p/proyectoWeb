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
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST)) {
include('conn.php');

	$register_username = $_POST['username'];
    $register_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
	
	$sql_existencia = "SELECT id FROM administradores WHERE usuario = ?";
	$stmt_existencia = $conexion->prepare($sql_existencia);
    $stmt_existencia->bind_param("s", $register_username);
    $stmt_existencia->execute();
    $stmt_existencia->store_result();

    if ($stmt_existencia->num_rows == 0) {
		$query = "INSERT INTO administradores (usuario, contraseña_hash) VALUES (?, ?)";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('ss', $register_username, $register_password);
    $stmt->execute();

   if ($stmt->affected_rows > 0) {
    echo '<script>alert("Registro exitoso."); window.location.href = "Index.php";</script>';
} else {
    echo '<script>alert("Error en el registro. Inténtelo de nuevo."); window.location.href = "registro.php";</script>';
}
$stmt->close();
	}else{
		echo '<script>alert("Error en el registro: El usuario ya existe."); window.location.href = "registro.php";</script>';
	}
	
    
$conexion->close();
}else{
	echo "<script>window.location.href = 'Index.php';</script>";
}