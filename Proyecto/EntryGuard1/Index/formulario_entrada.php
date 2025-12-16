<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['tipo'] == 'admin') {
    echo "<script>alert('Para salir debes cerrar sesion.'); window.location.href = '../Admin/Index.php';</script>";
    exit;
}
if (!isset($_SESSION['loggedin'])) {

    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../../index.php';</script>";
    exit;
}

date_default_timezone_set('America/Bogota'); 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	
	include('conn.php');

    if (isset($_POST["id_persona"])) {
    $id_persona = $_POST["id_persona"];
	$date_entrada = $_POST["date_entrada"];

	$consulta_existenciaa = "SELECT 'estudiantes' AS Tabla FROM estudiantes WHERE ID_Estudiante = ? 
								UNION 
							SELECT 'profesores' AS Tabla FROM profesores WHERE ID_Profesor = ?";
    $stmt_existenciaa = $conexion->prepare($consulta_existenciaa);
    $stmt_existenciaa->bind_param("ii", $id_persona, $id_persona);
    $stmt_existenciaa->execute();
    $stmt_existenciaa->store_result();
	if($stmt_existenciaa->num_rows > 0){
		 $stmt_existenciaa->bind_result($tabla);
		 $stmt_existenciaa->fetch();
		 $columna_id = ($tabla == "estudiantes") ? "ID_Estudiante" : "ID_Profesor";
		 $tipo = ($tabla == "estudiantes") ? "Estudiante" : "Profesor";
		 
	$consulta_existencia = "SELECT $columna_id FROM $tabla WHERE $columna_id = ?";
    $stmt_existencia = $conexion->prepare($consulta_existencia);
    $stmt_existencia->bind_param("i", $id_persona);
    $stmt_existencia->execute();
    $stmt_existencia->store_result();

    if ($stmt_existencia->num_rows > 0) {
		
		$consulta_foto = "SELECT Foto FROM $tabla WHERE $columna_id = $id_persona";
		$resultado_foto = $conexion->query($consulta_foto);
		$ar_foto = $resultado_foto->fetch_assoc();
		
        $consulta_verificacion = "SELECT ID_Registro FROM registros WHERE ID_Persona = ? AND Hora_Entrada IS NULL AND Fecha = CURDATE()";
        $stmt_verificacion = $conexion->prepare($consulta_verificacion);
        $stmt_verificacion->bind_param("i", $id_persona);
        $stmt_verificacion->execute();
        $stmt_verificacion->store_result();
        
        if ($stmt_verificacion->num_rows > 0) {          
            $hora_limite_llegada_tarde = strtotime('06:30 AM');
			$hora_entrada = strtotime($_POST["date_entrada"]);

            $llegada = ($hora_entrada > $hora_limite_llegada_tarde) ? 'Tarde' : 'A tiempo';

            $query = "UPDATE registros SET Hora_Entrada = ?, Llegada = ? WHERE ID_Persona = ? AND Hora_Entrada IS NULL AND Fecha = CURDATE()";
			$stmt = $conexion->prepare($query);
			$stmt->bind_param("ssi", $date_entrada, $llegada, $id_persona);

            $mensaje = $stmt->execute() ? "Entrada registrada correctamente." : "Error al registrar la entrada: " . $stmt->error;

            $stmt->close();
        } else {
            $mensaje = "ID con la entrada ya registrada.";
        }
    } else {
        $mensaje = "ID no encontrado en la base de datos.";
    }

    $stmt_existencia->close();
	$stmt_existenciaa->close();
		 
	}else{
		$mensaje = "ID no encontrado en la base de datos.";
	}
    
} else {
    $mensaje = "Todos los campos son requeridos.";
}


    $conexion->close();
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/Estilo.css">
    <link rel="icon" href="../images/cali.ico">
	<script src="https://unpkg.com/quagga@0.12.1/dist/quagga.min.js"></script>
    <title>Registrar Entrada</title>
</head>
<div class=" BB0"></div>
<body>
	<nav class="navtop">
        <h1>Registro Entrada</h1>
    </nav>
	<div class="block"></div>
	<div class="container">
	<div class="foto">
		<?php 
			if (isset($ar_foto['Foto'])) {
				echo "<img style='width: 300px;' src='data:image/jpeg;base64," . base64_encode($ar_foto['Foto']) . "'>";
			}
		?>
	</div>
	<?php
    if (isset($mensaje)) {
        echo "<p>$mensaje</p>";
    }
	
    ?>
	 <div id="camera-container" style="display: none;">
        <video id="preview"></video>
    </div>
    <button id="scan-button" style="margin: 20px;">Escanear Código de Barras</button>
    <form method="post" id="formulario">
        <label for="id_persona_">ID:</label>
        <input type="number" id="id_persona" name="id_persona" required value="<?php echo isset($codigoBarrasLeido) ? htmlspecialchars($codigoBarrasLeido) : ''; ?>">
        <br><br>
        <label for="date_entrada">Hora de Entrada:</label>
        <input type="text" id="date_entrada" name="date_entrada" value="<?php echo date('H:i'); ?>" readonly>
        <br><br>
		<div class="center">
        <input type="submit" value="Registrar Entrada">
		</div>
    </form>
    <form class="formulario" method="post" action="Index.php">
        <br><br><br>
        <button type="submit">Volver</button>
    </form>
    
	</div>
</body>
<script src="../js/scriptC.js"></script>
</html>
