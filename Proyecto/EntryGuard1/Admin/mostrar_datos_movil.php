<?php
if (session_id() !== ' ') {
    if (!empty($conexion)) {
        if (isset($_GET['search'])) {
            $id_persona = $_GET['search'];
            $consulta_existencia = "SELECT 'estudiantes' AS Tabla FROM estudiantes WHERE ID_Estudiante = ? 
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

                $consulta_datos_estudiante = "SELECT Nombre, Apellido, $grado, Foto FROM $tabla WHERE $columna_id = $id_persona";
                $resultado_datos_estudiante = $conexion->query($consulta_datos_estudiante);
                $fila_datos_estudiante = $resultado_datos_estudiante->fetch_assoc();

                echo "<tbody class='r'>";
                echo "<tr>";
                echo "<th>Nombre</th>";
                echo "<td>" . $fila_datos_estudiante['Nombre'] . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Apellido</th>";
                echo "<td>" . $fila_datos_estudiante['Apellido'] . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Grado</th>";
                if ($tabla == "estudiantes") {
                    echo "<td>" . $fila_datos_estudiante['Grado'] . "</td>";
                } else {
                    if (!empty($fila_datos_estudiante['Director_Grupo'])) {
                        echo "<td>" . $fila_datos_estudiante['Director_Grupo'] . "</td>";
                    } else {
                        echo "<td>No hay Grado</td>";
                    }
                }
                echo "</tr>";

                echo "<tr>";
                echo "<th>Tipo</th>";
                echo "<td>" . $tipo . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Foto</th>";
                echo "<td><img style='width: 100px;' src='data:image/jpeg;base64," . base64_encode($fila_datos_estudiante['Foto']) . "'></td>";
                echo "</tr>";

                echo "<tr class='ocult'>";
                echo "<th>Acciones</th>";
                echo "<td><a href='editare.php?id=" . $id_persona . "'>Editar</a></td>";
                echo "</tr>";
                echo "</tbody>";
            } else {
                echo "<tr><td colspan='5'>Por favor, introduce un ID válido.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Por favor, introduce el ID para realizar la consulta.</td></tr>";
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
