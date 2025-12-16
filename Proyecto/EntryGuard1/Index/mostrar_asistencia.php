<?php
if(session_id() !== ' '){
	if (!empty($conexion)) {
    
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $tipo_persona = $_POST['tipo_persona'];
        $fecha = $_POST['fecha'];

        $tabla = ($tipo_persona == "Estudiante") ? "estudiantes" : "profesores";
        $columna_id = ($tipo_persona == "Estudiante") ? "ID_Estudiante" : "ID_Profesor";

        $consulta_existencia = "SELECT $columna_id FROM $tabla WHERE $columna_id = ?";
        $stmt_existencia = $conexion->prepare($consulta_existencia);
        $stmt_existencia->bind_param("i", $id);
        $stmt_existencia->execute();
        $stmt_existencia->store_result();

        if ($stmt_existencia->num_rows > 0) {
            if ($tipo_persona === "Estudiante") {
                $sql_datos_personales = "SELECT 'Estudiante' AS Tipo_Persona, Nombre, Apellido, Grado FROM estudiantes WHERE ID_Estudiante = ?";
                $sql_asistencia = "SELECT * FROM registros WHERE ID_Persona = ? AND Tipo_Persona = 'Estudiante' AND DATE(Fecha) = ? AND Hora_Entrada IS NOT NULL AND Hora_Salida IS NOT NULL";
            } elseif ($tipo_persona === "Profesor") {
                $sql_datos_personales = "SELECT 'Profesor' AS Tipo_Persona, Nombre, Apellido, Materia, Director_Grupo FROM profesores WHERE ID_Profesor = ?";
                $sql_asistencia = "SELECT Hora_Entrada, Hora_Salida, Llegada, Salida FROM registros WHERE ID_Persona = ? AND Tipo_Persona = 'Profesor' AND DATE(Fecha) = ? AND Hora_Entrada IS NOT NULL AND Hora_Salida IS NOT NULL";
            }

            $stmt_datos_personales = $conexion->prepare($sql_datos_personales);
            $stmt_datos_personales->bind_param("i", $id);
            $stmt_datos_personales->execute();
            $result_datos_personales = $stmt_datos_personales->get_result();

            if ($result_datos_personales) {
                if ($result_datos_personales->num_rows > 0) {
                    while ($row = $result_datos_personales->fetch_assoc()) {
                        echo "<h2>Datos Personales:</h2>";
                        echo  $row["Tipo_Persona"] . "<br>";
                        echo  $row["Nombre"] . " ";
                        echo  $row["Apellido"] . "<br>";
                        if ($tipo_persona === "Estudiante") {
                            echo "Grado: " . $row["Grado"] . "<br>";
                        } elseif ($tipo_persona === "Profesor") {
                            echo "Materia: " . $row["Materia"] . "<br>";
                            echo "Director de Grupo: " . $row["Director_Grupo"] . "<br>";
                        }
                    }
                } else {
                    echo "No se encontraron datos personales para la búsqueda.";
                }
            } else {
                echo "Error en la consulta de datos personales: " . $conn->error;
            }

            $stmt_asistencia = $conexion->prepare($sql_asistencia);
            $stmt_asistencia->bind_param("is", $id, $fecha);
            $stmt_asistencia->execute();
            $result_asistencia = $stmt_asistencia->get_result();

            if ($result_asistencia) {
                echo "<h2>Registros de Asistencia:</h2>";
                if ($result_asistencia->num_rows > 0) {
                    while ($row = $result_asistencia->fetch_assoc()) {
                        echo "Hora Entrada: " . $row["Hora_Entrada"] . "<br>";
                        echo "Hora Salida: " . $row["Hora_Salida"] . "<br>";
                        echo "Llegó: " . $row["Llegada"] . "<br>";
                        echo "Salió: " . $row["Salida"] . "<br>";
                    }
                } else {
                    echo "No se encontraron registros de asistencia para la búsqueda, o el registro aún no está completo.";
                }
            } else {
                echo "Error en la consulta de registros de asistencia: " . $conn->error;
            }
        } else {
            echo "ID no encontrado en la base de datos";
        }
    } else {
        echo "Todos los campos son necesarios.";
    }
    $conexion->close();
}else{
	echo "<script>window.location.href = 'Index.php';</script>";
}
}else{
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
