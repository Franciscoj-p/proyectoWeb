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
        $date_salida = date('H:i');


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
		 $tipo_persona = ($tabla == "estudiantes") ? "Estudiante" : "Profesor";
		 
		 $consulta_existencia = "SELECT ID_Persona FROM registros WHERE ID_Persona = ? AND Tipo_Persona = ? AND Hora_Salida IS NULL AND Hora_Entrada IS NOT NULL";
        $stmt_existencia = $conexion->prepare($consulta_existencia);
        $stmt_existencia->bind_param("is", $id_persona, $tipo_persona);
        $stmt_existencia->execute();
        $stmt_existencia->store_result();

        if ($stmt_existencia->num_rows > 0) {
            if ($tipo_persona == 'Estudiante') {
				
				$consulta_foto = "SELECT Foto FROM estudiantes WHERE ID_Estudiante = $id_persona";
				$resultado_foto = $conexion->query($consulta_foto);
				$ar_foto = $resultado_foto->fetch_assoc();
				
                $consulta_persona = "SELECT Grado FROM estudiantes WHERE ID_Estudiante = ?";
                $stmt_persona = $conexion->prepare($consulta_persona); 
                $stmt_persona->bind_param("i", $id_persona);
                $stmt_persona->execute();
                $stmt_persona->store_result();
    
                if ($stmt_persona->num_rows > 0) {
                    $stmt_persona->bind_result($grado);
                    $stmt_persona->fetch();

					//Hora grado 10
                    if (preg_match('/^10-\d+$/', $grado)) {
                        $hora_salida_max = strtotime('3:40 PM');
                        $hora_salida_min = strtotime('3:20 PM');
						
					//Hora grado 11
                    } elseif (preg_match('/^11-\d+$/', $grado)) {
                        $hora_salida_max = strtotime('4:20 PM');
                        $hora_salida_min = strtotime('4:00 PM');
                    } else {
                        $hora_salida_max = strtotime('12:50 PM');
                        $hora_salida_min = strtotime('12:40 PM');
                    }
                }
            } elseif ($tipo_persona == 'Profesor') {
				$consulta_foto = "SELECT Foto FROM profesores WHERE ID_Profesor = $id_persona";
				$resultado_foto = $conexion->query($consulta_foto);
				$ar_foto = $resultado_foto->fetch_assoc();
				
                $hora_salida_max = strtotime('6:00 PM');
                $hora_salida_min = strtotime('12:40 PM');
            }

            if ($date_salida > $hora_salida_max) {
                $salida = 'Tarde';
            } elseif ($date_salida < $hora_salida_min) {
                $salida = 'Antes';
            } else {
                $salida = 'A tiempo';
            }

            $query = "UPDATE registros SET Hora_Salida = ?, Salida = ? WHERE ID_Persona = ? AND Tipo_Persona = ? AND Hora_Salida IS NULL";
            $stmt = $conexion->prepare($query);
            $stmt->bind_param("ssis", $date_salida, $salida, $id_persona, $tipo_persona);

            $mensaje = $stmt->execute() ? "Salida registrada correctamente." : "Error al registrar la salida: " . $stmt->error;

            $stmt->close();
        } else {
            $mensaje = "ID no encontrado en la base de datos o ya se registró la salida.";
        }

        $stmt_existencia->close();
    
		 
	}else{
		$mensaje = "ID no encontrado en la base de datos.";
	}

        } else {
        $mensaje = "Todos los campos son requeridos";
    }

    $conexion->close();
}
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/Estilo.css">
    <link rel="icon" href="../images/cali.ico">
    <script src="https://unpkg.com/quagga@0.12.1/dist/quagga.min.js"></script>
    <title>Registrar Salida</title>
</head>
<div class=" BB0"></div>
<body>
    <nav class="navtop">
        <h1>Registro Salida</h1>
    </nav>
	<div class="block"></div>
    <div class="container">
        <div id="camera-container" style="display: none;">
            <video id="preview"></video>
        </div>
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
        <button id="scan-button" style="margin: 20px;">Escanear Código de Barras</button>
        <form method="post" id="formulario">
            <label for="id_persona">ID:</label>
            <input type="number" id="id_persona" name="id_persona" required>
            <br><br>
            <label for="date_salida">Hora de Salida:</label>
            <input type="text" id="date_salida" name="date_salida" value="<?php echo date('H:i'); ?>" readonly>
            <br><br>
			<div class="center">
            <input type="submit" value="Registrar Salida">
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

