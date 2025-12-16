<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['tipo'] == 'admin') {
    echo "<script>alert('Para salir debes cerrar sesion.'); window.location.href = '../Admin/Index.php';</script>";
    exit;
}
if (!isset($_SESSION['loggedin'])) {

    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../../index.php';</script>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST)) {
include('conn.php');

$query = "SELECT id, contraseña_hash FROM administradores WHERE usuario = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param('s', $_POST['username']);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $hashed_password);
    $stmt->fetch();

    if (password_verify($_POST['password'], $hashed_password)) {
        session_start();
		session_regenerate_id(true);
        $_SESSION['name'] = $_POST['username'];
		$_SESSION['tipo'] = 'admin';
        header('Location: ../Admin/');
    } else {
        echo '<script>alert("Error en el login. Inténtelo de nuevo."); window.location.href = "admin.php";</script>';
    }
} else {
    echo '<script>alert("Error en el login. Inténtelo de nuevo."); window.location.href = "admin.php";</script>';
}

$stmt->close();
$conexion->close();
}else{
	echo "<script>window.location.href = 'Index.php';</script>";
}