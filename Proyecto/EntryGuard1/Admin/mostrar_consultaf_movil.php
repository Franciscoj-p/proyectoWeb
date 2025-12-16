<?php
if (session_id() !== ' ') {
    if (!empty($conexion)) {

        // Parámetros de paginación
        $pagina_actual = isset($_GET['paginaf']) ? (int)$_GET['paginaf'] : 1;
        $tamano_pagina = 4; // Número de registros por página

        // Calcular el desplazamiento
        $desplazamiento = ($pagina_actual - 1) * $tamano_pagina;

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

                $consulta_registros = "
                    SELECT * FROM registros 
                    WHERE ID_Persona = $estudiante_id AND Llegada = 'Falta' 
                    ORDER BY Fecha DESC
                    LIMIT $desplazamiento, $tamano_pagina
                ";

                $resultado_registros = $conexion->query($consulta_registros);

                $sql_total = "SELECT COUNT(*) AS total FROM registros WHERE ID_Persona = $estudiante_id AND Llegada = 'Falta'";
                $resultado_total = $conexion->query($sql_total);
                $total_registros = $resultado_total->fetch_assoc()['total'];

                $total_paginas = ceil($total_registros / $tamano_pagina);

                if ($resultado_registros->num_rows > 0) {
                    while ($fila = $resultado_registros->fetch_assoc()) {
                        echo "<tbody class='r'>";
                        echo "<tr>";
                        echo "<th>ID</th>";
                        echo "<td>" . $fila['ID_Registro'] . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<th>Fecha</th>";
                        echo "<td>" . $fila['Fecha'] . "</td>";
                        echo "</tr>";
                        echo "</tbody>";
                    }

                    // Mostrar enlaces de paginación
                    echo "<tr class='ocult'>";
                    echo "<td colspan='8'>";
                    echo "<div class='pagination'>";

                    // Enlace "Anterior"
                    if ($pagina_actual > 1) {
                        echo "<a class='pagin' href='consulta.php?search=$id_persona&paginaf=" . ($pagina_actual - 1) . "'>Anterior</a>";
                    } else {
                        echo "<span class='disabled pagin'>Anterior</span>";
                    }

                    // Enlaces de páginas
                    echo "<div class='pagi' style='display: inline-block; margin: 0 15px 0 15px;'>";
                    // Mostrar enlace a la página 1
                    if ($pagina_actual > 3) {
                        echo "<a class='aa' href='consulta.php?search=$id_persona&paginaf=1'>1</a>";
                    }

                    // Mostrar puntos suspensivos si hay más de 4 páginas
                    if ($pagina_actual > 4) {
                        echo "<span style='margin: 5px;'>...</span>";
                    }

                    // Mostrar hasta 4 páginas antes de la página actual
                    for ($i = max(1, $pagina_actual - 2); $i < $pagina_actual; $i++) {
                        echo "<a class='aa' href='consulta.php?search=$id_persona&paginaf=$i'>$i</a>";
                    }

                    // Mostrar la página actual
                    echo "<span class='current'>$pagina_actual</span>";

                    // Mostrar hasta 4 páginas después de la página actual
                    for ($i = $pagina_actual + 1; $i <= min($total_paginas, $pagina_actual + 2); $i++) {
                        echo "<a class='aa' href='consulta.php?search=$id_persona&paginaf=$i'>$i</a>";
                    }

                    // Mostrar puntos suspensivos si hay más de 4 páginas restantes
                    if ($total_paginas - $pagina_actual > 3) {
                        echo "<span style='margin: 5px;'>...</span>";
                    }

                    // Mostrar enlace a la última página
                    if ($total_paginas - $pagina_actual > 2) {
                        echo "<a class='aa' href='consulta.php?search=$id_persona&paginaf=$total_paginas'>$total_paginas</a>";
                    }
                    echo "</div>";

                    // Enlace "Siguiente"
                    if ($pagina_actual < $total_paginas) {
                        echo "<a class='pagin' href='consulta.php?search=$id_persona&paginaf=" . ($pagina_actual + 1) . "'>Siguiente</a>";
                    } else {
                        echo "<span class='disabled pagin'>Siguiente</span>";
                    }

                    echo "</div>";
                    echo "</td>";
                    echo "</tr>";
                } else {
                    echo "<tr><td colspan='2'>No se encontraron faltas para el ID: $estudiante_id</td></tr>";
                }
            } else {
                echo "<tr><td colspan='2'>Por favor, introduce un ID válido.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='2'>Por favor, introduce el ID para realizar la consulta.</td></tr>";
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
