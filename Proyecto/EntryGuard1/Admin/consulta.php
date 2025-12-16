<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../../Index.php';</script>";
    exit;
}
if (isset($_SESSION['loggedin']) && $_SESSION['tipo'] == 'user') {
    echo "<script>alert('Por favor, inicia sesión para acceder.'); window.location.href = '../Index/Admin.php';</script>";
    exit;
}
include('conn.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="icon" href="../images/cali.ico">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css"
        integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="loggedin">
	<nav class="navtop">
	<div class="logo">
        <h1>Administracion</h1>
	</div>
		<div class="nav_links">
		<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        <a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a>
		</div>
		<div class="desp_menu">
		<a class="menu_btn"><i class="fa-solid fa-bars"></i>Menu</a>
		</div>
    </nav>
	<div class="cont_menu">
	<div class="menu">
		<a href="cerrar-sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        <a href="Index.php"><i class="fa-solid fa-house"></i>Inicio</a>
	</div>
	</div>
    <div class="content">
        <h1>Base de Datos</h1>
        <h2>Consultar Datos y Asistencia</h2>
        <form style="display: inline-flex; justify-content: center;" method="GET" action="">
            <input style="margin: 1%;"type="text" id="search" name="search" placeholder="Ingrese ID" required>
            <button style=" width: fit-content; margin: 1%; " type="submit"><i class="fas fa-search"></i></button>
        </form>
        <div style="box-shadow: none;">
            <div class="result" id="resultados">
                <div class="m_content">
                    <h3>Datos </h3>
                    <table class="tabla_d">
                        <tr>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Grado</th>
							<th>Tipo</th>
                            <th>Foto</th>
                            <th colspan="2">Acciones</th>
                        </tr>
                        <?php include('mostrar_consultae.php'); ?>
                    </table>
					<table class="tabla_m">
					<?php include('mostrar_datos_movil.php'); ?>
					</table>
                </div>
                <div class="m_content">
                    <h3>Análisis de asistencia:</h3>
                    <table class="tabla_d">
                        </tr>
						<th>Dias de clase:</th>
                        <th>Llegadas tarde</th>
                        <th>Llegadas a tiempo</th>
                        <th>Faltas</th>
                        <th>Salidas antes</th>
						<th>Salidas a tiempo</th>
                        <th>Salidas tarde</th>
                        </tr>
                        <?php include('mostrar_consultaa.php'); ?>
                    </table>
					 <table class="tabla_m">
					<?php include('mostrar_asistencia_movil.php'); ?>
					</table>
                </div>
                <div class="m_content">
                    <h3>Registros </h3>
                    <table id="consultar" class="tabla_d">
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Hora Entrada</th>
                            <th>Hora Salida</th>
                            <th>Llegada</th>
                            <th>Salida</th>
                            <th>Excusa Llegada</th>
                            <th>Excusa Salida</th>
                            <th>Acciones</th>
                        </tr>
                        <?php include('mostrar_consultar.php'); ?>
                    </table>
					 <table class="tabla_m">
					<?php include('mostrar_consultar_movil.php'); ?>
					</table>
                </div>
                <div class="m_content">
                    <h3>Faltas </h3>
                    <table id="consultaf" class="tabla_d">
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                        </tr>
                        <?php include('mostrar_consultaf.php'); ?>
                    </table>
					 <table class="tabla_m">
					<?php include('mostrar_consultaf_movil.php'); ?>
					</table>
                </div>
				<?php if (isset($_GET['search'])) { ?>
					<button onclick="imprimirYGuardar()"><i class="fas fa-print"></i> Imprimir Resultados</button>
				<?php } ?>
				
            </div>
            <div class="result" id="excusas">
                <h2>EXCUSAS</h2>
                <form id="myForm" method="post" enctype="multipart/form-data">
                    <label for="registro_id">ID del Registro:</label>
                    <input type="number" name="registro_id" id="registro_id"><br>
                    <label for="columna">Columna a editar:</label>
                    <select name="columna" id="columna">
                        <option value="Llegada">Llegada</option>
                        <option value="Salida">Salida</option>
                    </select><br>
                    <input type="hidden" name="valor" value="Excusa">
                    <label for="excusa">Adjuntar excusa:</label>
                    <input type="file" name="excusa" id="excusa" accept=".pdf"><br>
                    <textarea rows="4" cols="60" style="resize: none;"
                        placeholder="Aquí podrás poner excusas en las llegadas tardías, faltas, etc.. Por favor, adjunta una excusa en formato PDF, máximo 5mb"
                        readonly></textarea><br>
                    <input type="submit" value="Actualizar Estado">
                </form>
            </div>
        </div>
    </div>
</body>
<script src="../js/menuu.js"></script>
<script>
        function imprimirYGuardar() {
            window.print();
        }
	
    document.getElementById("myForm").addEventListener("submit", function (event) {
        event.preventDefault(); 
        var formData = new FormData(this);
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "actualizar_estado.php", true);
        xhr.onload = function () {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                alert(response.success);
                location.reload();
            } else if (response.error) {
                alert(response.error); 
            }
        };
        xhr.send(formData);
        return false;
    });
</script>
</html>
