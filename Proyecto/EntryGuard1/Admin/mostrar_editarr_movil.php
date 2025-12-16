<?php
if(session_id() !== ' '){
	if (!empty($conexion)) {
if (isset($_GET['id'])) {
    $id_registro = $_GET['id'];

    $consulta_registros = "SELECT * FROM registros WHERE ID_Registro = $id_registro";

    $resultado_registros = $conexion->query($consulta_registros);
	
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
        echo "<td>" . $fila['Hora_Entrada'] . "</td>";
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Hora Salida</th>";
        echo "<td>" . $fila['Hora_Salida'] . "</td>";
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Llegada</th>";
        echo "<td>" . $fila['Llegada'] . "</td>";
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Salida</th>";
        echo "<td>" . $fila['Salida'] . "</td>";
        echo "</tr>";
		
        echo "<tr>";
        echo "<th>Excusa Llegada</th>";
		echo "<td>";
        if($fila['excusaL']){
			echo '<a href="' . $fila['excusaL'] . '" download>Descargar archivo</a>';
		}else{
			echo "No hay archivo adjunto";
		}
		echo "</td>";
        echo "</tr>";
		
		echo "<tr>";
        echo "<th>Excusa Salida</th>";
		echo "<td>";
        if($fila['excusaS']){
			echo '<a href="' . $fila['excusaS'] . '" download>Descargar archivo</a>';
		}else{
			echo "No hay archivo adjunto";
		}
		echo "</td>";
        echo "</tr>";
		echo "</tbody>";
		}
            } 
			}else{
	echo "<script>window.location.href = 'Index.php';</script>";
}
}else{
	echo "<script>window.location.href = 'Index.php';</script>";
}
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
