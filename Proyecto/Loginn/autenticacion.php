<?php
include('conn.php');

$query = "SELECT id, clave FROM redirec WHERE codigo = ?";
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
        $_SESSION['loggedin'] = TRUE;
        $_SESSION['codigo'] = $_POST['username'];
		$_SESSION['tipo'] = 'user';
        header('Location: redirec.php');
    } else {
        header('Location: index.html');
    }
} else {
    header('Location: index.html');
}

$stmt->close();
$conexion->close();
?>
