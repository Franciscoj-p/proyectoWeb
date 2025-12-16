<?php
if (session_id() !== '') {
    if (!empty($conexion)) {
        if (isset($_GET['search'])) {
            $id_persona = $_GET['search'];
            $consulta_existencia = "
                SELECT 'estudiantes' AS Tabla FROM estudiantes WHERE ID_Estudiante = ? 
                UNION 
                SELECT 'profesores' AS Tabla FROM profesores WHERE ID_Profesor = ?
            ";
            $stmt_existencia = $conexion->prepare($consulta_existencia);
            $stmt_existencia->bind_param("ii", $id_persona, $id_persona);
            $stmt_existencia->execute();
            $stmt_existencia->store_result();

            if ($stmt_existencia->num_rows > 0) {
                $estudiante_id = $_GET['search'];

                $consulta_llegadas_tarde = "SELECT COUNT(*) AS llegadas_tarde FROM registros WHERE ID_Persona = $estudiante_id AND Llegada = 'Tarde'";
                $consulta_llegadas_aTiempo = "SELECT COUNT(*) AS llegadas_antes FROM registros WHERE ID_Persona = $estudiante_id AND Llegada = 'A tiempo'";
                $consulta_faltas = "SELECT COUNT(*) AS faltas FROM registros WHERE ID_Persona = $estudiante_id AND Llegada = 'Falta'";
                $consulta_salidas_tarde = "SELECT COUNT(*) AS salidas_tarde FROM registros WHERE ID_Persona = $estudiante_id AND Salida = 'Tarde'";
                $consulta_salidas_aTiempo = "SELECT COUNT(*) AS salidas_a FROM registros WHERE ID_Persona = $estudiante_id AND Salida = 'A tiempo'";
                $consulta_salidas_antes = "SELECT COUNT(*) AS salidas_antes FROM registros WHERE ID_Persona = $estudiante_id AND Salida = 'Antes'";

                $resultado_llegadas_tarde = $conexion->query($consulta_llegadas_tarde);
                $resultado_llegadas_aTiempo = $conexion->query($consulta_llegadas_aTiempo);
                $resultado_faltas = $conexion->query($consulta_faltas);
                $resultado_salidas_tarde = $conexion->query($consulta_salidas_tarde);
                $resultado_salidas_aTiempo = $conexion->query($consulta_salidas_aTiempo);
                $resultado_salidas_antes = $conexion->query($consulta_salidas_antes);

                $fila_llegadas_tarde = $resultado_llegadas_tarde->fetch_assoc();
                $fila_llegadas_aTiempo = $resultado_llegadas_aTiempo->fetch_assoc();
                $fila_faltas = $resultado_faltas->fetch_assoc();
                $fila_salidas_tarde = $resultado_salidas_tarde->fetch_assoc();
                $fila_salidas_aTiempo = $resultado_salidas_aTiempo->fetch_assoc();
                $fila_salidas_antes = $resultado_salidas_antes->fetch_assoc();

                $total_dias_de_clase = $fila_llegadas_tarde['llegadas_tarde'] + $fila_llegadas_aTiempo['llegadas_antes'] + $fila_faltas['faltas'];

                echo "<tbody class='r'>";
                echo "<tr>";
                echo "<th>Días de clase</th>";
                echo "<td>" . $total_dias_de_clase . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Llegadas Tarde</th>";
                echo "<td>" . $fila_llegadas_tarde['llegadas_tarde'] . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Llegadas a Tiempo</th>";
                echo "<td>" . $fila_llegadas_aTiempo['llegadas_antes'] . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Faltas</th>";
                echo "<td>" . $fila_faltas['faltas'] . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Salidas Antes</th>";
                echo "<td>" . $fila_salidas_antes['salidas_antes'] . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Salidas a Tiempo</th>";
                echo "<td>" . $fila_salidas_aTiempo['salidas_a'] . "</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<th>Salidas Tarde</th>";
                echo "<td>" . $fila_salidas_tarde['salidas_tarde'] . "</td>";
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
        echo "<script>alert('No tienes acceso a esta área.'); window.location.href = '../Index/Admin.php';</script>";
        exit;
    }
}
?>
