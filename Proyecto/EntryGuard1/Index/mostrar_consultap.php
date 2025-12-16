<?php
if(session_id() !== ' '){
	if (!empty($conexion)) {
if (isset($_POST['consultar'])) {
    $id_ = $_POST["id"];
    $tipo_persona = $_POST["tipo_persona"];

    $tabla = ($tipo_persona == "Estudiante") ? "estudiantes" : "profesores";
    $columna_id = ($tipo_persona == "Estudiante") ? "ID_Estudiante" : "ID_Profesor";

    $consulta_existencia = "SELECT $columna_id FROM $tabla WHERE $columna_id = ?";
    $stmt_existencia = $conexion->prepare($consulta_existencia);
    $stmt_existencia->bind_param("i", $id_);
    $stmt_existencia->execute();
    $stmt_existencia->store_result();

    if ($stmt_existencia->num_rows > 0) {
        $sql_registros = "SELECT * FROM registros WHERE ID_Persona = ? AND Tipo_Persona = ? AND Hora_Salida IS NULL AND DATE_FORMAT(Fecha, '%Y-%m-%d') = CURDATE() AND Hora_Entrada IS NOT NULL";
        $stmt_registros = $conexion->prepare($sql_registros);
        $stmt_registros->bind_param("is", $id_, $tipo_persona);
        $stmt_registros->execute();
        $result_registros = $stmt_registros->get_result();

        if ($result_registros->num_rows > 0) {
            echo "Esta persona está dentro de la institución.";
            while ($row = $result_registros->fetch_assoc()) {
                echo "<h2>Datos de entrada:</h2>";
                echo "Hora Entrada: " . $row["Hora_Entrada"] . "<br>";
                echo "Llegó: " . $row["Llegada"] . "<br>";
            }
        } else {
            echo "Esa persona no está dentro de la institución.";
        }

        $sql_datos_personales = "";
        if ($tipo_persona === "Estudiante") {
            $sql_datos_personales = "SELECT Nombre, Apellido, Grado FROM estudiantes WHERE ID_Estudiante = ?";
        } elseif ($tipo_persona === "Profesor") {
            $sql_datos_personales = "SELECT Nombre, Apellido, Materia, Director_Grupo FROM profesores WHERE ID_Profesor = ?";
        }

        $stmt_datos_personales = $conexion->prepare($sql_datos_personales);
        $stmt_datos_personales->bind_param("i", $id_);
        $stmt_datos_personales->execute();
        $result_datos_personales = $stmt_datos_personales->get_result();

        if ($result_datos_personales->num_rows > 0) {
            echo "<h2>Datos Personales:</h2>";
            while ($row = $result_datos_personales->fetch_assoc()) {
                echo $row["Nombre"] . " ";
                echo $row["Apellido"] . "<br>";
                if ($tipo_persona === "Estudiante") {
                    echo "Grado: " . $row["Grado"] . "<br>";
                } elseif ($tipo_persona === "Profesor") {
                    echo "Materia: " . $row["Materia"] . "<br>";
                    echo "Director de Grupo: " . $row["Director_Grupo"] . "<br>";
                }
            }
        }

        $stmt_registros->close();
        $stmt_datos_personales->close();
    } else {
        echo "ID no encontrado en la base de datos";
    }
} else {
    echo "Todos los campos son requeridos";
}
$conexion->close();
}else{
	echo "<script>window.location.href = 'Index.php';</script>";
}
}
else{
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['tipo'] == 'admin') {
    echo "<script>alert('Para salir debes cerrar sesion.'); window.location.href = '../Admin/Index.php';</script>";
    exit;
}
if (!isset($_SESSION['loggedin'])) {

    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../../index.php';</script>";
    exit;
}
}
