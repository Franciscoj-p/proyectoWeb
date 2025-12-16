<?php
if (session_id() !== ' ') {
    if (!empty($conexion)) {
        // Parámetros de paginación
        $pagina_actual = isset($_GET['paginar']) ? (int)$_GET['paginar'] : 1;
        $tamano_pagina = 1; // Número de registros por página

        // Calcular el desplazamiento
        $desplazamiento = ($pagina_actual - 1) * $tamano_pagina;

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

                $consulta_registros = "SELECT * FROM registros WHERE ID_Persona = $id_persona AND Llegada != 'Falta'
                                       ORDER BY Fecha DESC
                                       LIMIT $desplazamiento, $tamano_pagina";

                $resultado_registros = $conexion->query($consulta_registros);

                $sql_total = "SELECT COUNT(*) AS total FROM registros WHERE ID_Persona = $id_persona AND Llegada != 'Falta'";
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

                        echo "<tr>";
                        echo "<th>Hora Entrada</th>";
                        echo "<td>" . (!empty($fila['Hora_Entrada']) ? $fila['Hora_Entrada'] : "No Hay") . "</td>";
                        echo "</tr>";

                        echo "<tr>";
                        echo "<th>Hora Salida</th>";
                        echo "<td>" . (!empty($fila['Hora_Salida']) ? $fila['Hora_Salida'] : "No Hay") . "</td>";
                        echo "</tr>";

                        echo "<tr>";
                        echo "<th>Llegada</th>";
                        echo "<td>" . (!empty($fila['Llegada']) ? $fila['Llegada'] : "No Hay") . "</td>";
                        echo "</tr>";

                        echo "<tr>";
                        echo "<th>Salida</th>";
                        echo "<td>" . (!empty($fila['Salida']) ? $fila['Salida'] : "No Hay") . "</td>";
                        echo "</tr>";

                        echo "<tr>";
                        echo "<th>Excusa Llegada</th>";
                        if (!empty($fila['excusaL'])) {
                            echo '<td><a href="' . $fila['excusaL'] . '" download>Descargar archivo</a></td>';
                        } else {
                            echo "<td>No hay archivo adjunto</td>";
                        }
                        echo "</tr>";

                        echo "<tr>";
                        echo "<th>Excusa Salida</th>";
                        if (!empty($fila['excusaS'])) {
                            echo '<td><a href="' . $fila['excusaS'] . '" download>Descargar archivo</a></td>';
                        } else {
                            echo "<td>No hay archivo adjunto</td>";
                        }
                        echo "</tr>";

                        echo "<tr class='ocult'>";
                        echo "<th>Acciones</th>";
                        echo "<td><a href='editarr.php?id=" . $fila['ID_Registro'] . "'>Editar</a></td>";
                        echo "</tr>";
                        echo "</tbody>";
                    }

                    // Mostrar enlaces de paginación
                    echo "<tr class='ocult'>";
                    echo "<td colspan='9'>";
                    echo "<div class='pagination'>";

                    // Enlace "Anterior"
                    if ($pagina_actual > 1) {
                        echo "<a class='pagin' href='consulta.php?search=$id_persona&paginar=" . ($pagina_actual - 1) . "'>Anterior</a>";
                    } else {
                        echo "<span class='disabled pagin'>Anterior</span>";
                    }

                    // Enlaces de páginas
                    echo "<div class='pagi' style='display: inline-block; margin: 0 15px 0 15px;'>";
                    // Mostrar enlace a la página 1
                    if ($pagina_actual > 3) {
                        echo "<a class='aa' href='consulta.php?search=$id_persona&paginar=1'>1</a>";
                    }

                    // Mostrar puntos suspensivos si hay más de 4 páginas
                    if ($pagina_actual > 4) {
                        echo "<span style='margin: 5px;'>...</span>";
                    }

                    // Mostrar hasta 4 páginas antes de la página actual
                    for ($i = max(1, $pagina_actual - 2); $i < $pagina_actual; $i++) {
                        echo "<a class='aa' href='consulta.php?search=$id_persona&paginar=$i'>$i</a>";
                    }

                    // Mostrar la página actual
                    echo "<span class='current'>$pagina_actual</span>";

                    // Mostrar hasta 4 páginas después de la página actual
                    for ($i = $pagina_actual + 1; $i <= min($total_paginas, $pagina_actual + 2); $i++) {
                        echo "<a class='aa' href='consulta.php?search=$id_persona&paginar=$i'>$i</a>";
                    }

                    // Mostrar puntos suspensivos si hay más de 4 páginas restantes
                    if ($total_paginas - $pagina_actual > 3) {
                        echo "<span style='margin: 5px;'>...</span>";
                    }

                    // Mostrar enlace a la última página
                    if ($total_paginas - $pagina_actual > 2) {
                        echo "<a class='aa' href='consulta.php?search=$id_persona&paginar=$total_paginas'>$total_paginas</a>";
                    }
                    echo "</div>";

                    // Enlace "Siguiente"
                    if ($pagina_actual < $total_paginas) {
                        echo "<a class='pagin' href='consulta.php?search=$id_persona&paginar=" . ($pagina_actual + 1) . "'>Siguiente</a>";
                    } else {
                        echo "<span class='disabled pagin'>Siguiente</span>";
                    }

                    echo "</div>";
                    echo "</td>";
                    echo "</tr>";
                } else {
                    echo "<tr><td colspan='9'>No se encontraron registros para el ID: $id_persona</td></tr>";
                }
            } else {
                echo "<tr><td colspan='9'>Por favor, introduce un ID válido.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='9'>Por favor, introduce el ID para realizar la consulta.</td></tr>";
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
