<?php
session_start();

$DATABASE_HOST = 'localhost';
$DATABASE_USER = 'root';
$DATABASE_PASS = '';
$DATABASE_NAME = 'redireccion';

$conexion = new mysqli($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

if ($conexion->connect_error) {
    exit('Fallo en la conexión de MySQL:' . $conexion->connect_error);
}

if (isset($_POST['username'], $_POST['password'])) {
    $register_username = $_POST['username'];
    $register_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
	$producto = $_POST['producto'];
	
    $query = "INSERT INTO redirec (codigo, clave, producto) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('sss', $register_username, $register_password, $producto);
    $stmt->execute();

   if ($stmt->affected_rows > 0) {
    echo '<script>alert("Registro exitoso."); window.location.href = "index.html";</script>';
} else {
    echo '<script>alert("Error en el registro. Inténtelo de nuevo."); window.location.href = "index.html";</script>';
}


    $stmt->close();
} else {
    header('Location: registro.html');
    exit();
}

$conexion->close();
?>

