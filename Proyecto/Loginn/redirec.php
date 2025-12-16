<?php
session_start();
include('conn.php');
$codigo = $_SESSION['codigo'];
$sql = "SELECT producto FROM redirec WHERE codigo = '$codigo'";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $producto = $row["producto"];
    header("Location: ../$producto/");
} else {
    header('Location: index.html');
}
