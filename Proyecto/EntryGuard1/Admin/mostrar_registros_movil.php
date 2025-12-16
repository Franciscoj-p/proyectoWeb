<?php
if(session_id() !== ' '){
	
if (!empty($conexion)) {
$resultado = $conexion->query($sql);
if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        
		echo "<tbody class='r'>";
	echo "<th>ID</th>";
        echo "<td>" . $fila['ID_Persona'] . "</td>";
        echo "</tr>";
        
		echo "<tr>";
        echo "<th>Tipo de persona</th>";
        echo "<td>" . $fila['Tipo_Persona'] . "</td>";
        echo "</tr>";
		
        echo "<tr>";
        echo "<th>Nombre</th>";
        if($fila['Tipo_Persona'] == 'Estudiante'){
			echo "<td>" . $fila['Nombre_Estudiante'] . "</td>";
		}else{
			echo "<td>" . $fila['Nombre_Profesor'] . "</td>";
		}
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Apellido</th>";
        if($fila['Tipo_Persona'] == 'Estudiante'){
			echo "<td>" . $fila['Apellido_Estudiante'] . "</td>";
		}else{
			echo "<td>" . $fila['Apellido_Profesor'] . "</td>";
		}
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Grado</th>";
        echo "<td>" . $fila['GradoDirector'] . "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<th>Fecha</th>";
        echo "<td>" . $fila['Fecha'] . "</td>";
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Hora Entrada</th>";
        echo "<td>" . $fila['Hora_Entrada'] . "</td>";
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Hora Salida</th>";
        echo "<td>" . $fila['Hora_Salida'] . "</td>";
        echo "</tr>";
		echo "</tbody>";
		
    }
} else {
    echo "<tr><td colspan='8'>No se han registrado personas</td></tr>";
}

// Mostrar enlaces de paginación
echo "<tr>";
echo "<td colspan='8'>";
echo "<div class='pagination'>";

// Enlace "Anterior"
if ($pagina_actual > 1) {
    echo "<a href='?pagina=" . ($pagina_actual - 1) . "'>Anterior</a>";
} else {
    echo "<span class='disabled'>Anterior</span>";
}


// Enlaces de páginas

echo "<div class='pagi' style='display: inline-block; margin: 0 15px 0 15px;'>";
// Mostrar enlace a la página 1
if ($pagina_actual > 3) {
    echo "<a href='?pagina=1'>1</a>";
}

// Mostrar puntos suspensivos si hay más de 4 páginas
if ($pagina_actual > 4) {
    echo "<span style='margin: 5px;'>...</span>";
}

// Mostrar hasta 4 páginas antes de la página actual
for ($i = max(1, $pagina_actual - 2); $i < $pagina_actual; $i++) {
    echo "<a href='?pagina=$i'>$i</a>";
}

// Mostrar la página actual
echo "<span class='current'>$pagina_actual</span>";

// Mostrar hasta 4 páginas después de la página actual
for ($i = $pagina_actual + 1; $i <= min($total_paginas, $pagina_actual + 2); $i++) {
    echo "<a href='?pagina=$i'>$i</a>";
}

// Mostrar puntos suspensivos si hay más de 4 páginas restantes
if ($total_paginas - $pagina_actual > 3) {
    echo "<span style='margin: 5px;'>...</span>";
}

// Mostrar enlace a la última página
if ($total_paginas - $pagina_actual > 2) {
    echo "<a href='?pagina=$total_paginas'>$total_paginas</a>";
}

echo "</div>";

// Enlace "Siguiente"
if ($pagina_actual < $total_paginas) {
    echo "<a href='?pagina=" . ($pagina_actual + 1) . "'>Siguiente</a>";
} else {
    echo "<span class='disabled'>Siguiente</span>";
}

echo "</div>";
echo "</td>";
echo "</tr>";
}else{
	echo "<script>window.location.href = 'Index.php';</script>";
}
$conexion->close();

}else{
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
