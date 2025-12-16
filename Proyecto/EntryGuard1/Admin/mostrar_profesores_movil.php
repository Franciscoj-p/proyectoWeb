<?php
if(session_id() !== ' '){
	if (!empty($conexion)) {

// Parámetros de paginación
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$tamano_pagina = 10; // Número de registros por página

// Calcular el desplazamiento
$desplazamiento = ($pagina_actual - 1) * $tamano_pagina;

$sql_total = "SELECT COUNT(*) AS total FROM profesores";
$resultado_total = $conexion->query($sql_total);
$total_registros = $resultado_total->fetch_assoc()['total'];

$total_paginas = ceil($total_registros / $tamano_pagina);

if(isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $sql = "SELECT * FROM profesores WHERE Materia LIKE '%$searchTerm%' OR Apellido LIKE '%$searchTerm%'
			LIMIT $desplazamiento, $tamano_pagina";
} else {
$sql = "SELECT * FROM profesores
		LIMIT $desplazamiento, $tamano_pagina";
}
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
	
	echo "<tbody class='r'>";
	echo "<tr>";
        echo "<th>ID</th>";
        echo "<td>" . $fila['ID_Profesor'] . "</td>";
        echo "</tr>";
        
        echo "<tr>";
        echo "<th>Nombre</th>";
        echo "<td>" . $fila['Nombre'] . "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<th>Apellido</th>";
        echo "<td>" . $fila['Apellido'] . "</td>";
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Materia</th>";
        echo "<td>" . $fila['Materia'] . "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<th>Grado</th>";
         if(!empty($fila['Director_Grupo'])){
				echo "<td>" . $fila['Director_Grupo'] . "</td>";  
			}else{
				echo "<td>No hay</td>";
			}
        echo "</tr>";
		
		echo "<tr>";
        echo "<th colspam='2'>Acciones</th>";
        echo "<td><a href='editare.php?id=" . $fila['ID_Profesor'] . "'>Editar</a></td>";
		echo "<td><a style='color: red;' href='eliminar.php?id=" . $fila['ID_Profesor'] . "' onclick=\"return confirm('¿Estás seguro de eliminar la persona seleccionada?');\">Eliminar</a></td>";
        echo "</tr>";
		echo "</tbody>";

    }
} else {
    echo "<tr><td colspan='5'>No hay profesores registrados</td></tr>";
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
