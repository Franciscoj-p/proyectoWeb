<?php
if (session_id() !== '') {
    if (!empty($conexion)) {
        if (isset($_POST['id_registro']) && isset($_POST['llegada']) && isset($_POST['salida']) && isset($_FILES['excusaL']) && isset($_FILES['excusaS'])) {

            $id_registro = $_POST['id_registro'];
            $llegada = $_POST['llegada'];
            $salida = $_POST['salida'];

            $excusaL_file = (isset($_FILES["excusaL"]) && $_FILES["excusaL"]["name"] != '') ? $_FILES["excusaL"]["name"] : NULL;
            $excusaS_file = (isset($_FILES["excusaS"]) && $_FILES["excusaS"]["name"] != '') ? $_FILES["excusaS"]["name"] : NULL;
            $excusaL_tmp_name = (isset($_FILES["excusaL"]) && $_FILES["excusaL"]["name"] != '') ? $_FILES["excusaL"]["tmp_name"] : NULL;
            $excusaS_tmp_name = (isset($_FILES["excusaS"]) && $_FILES["excusaS"]["name"] != '') ? $_FILES["excusaS"]["tmp_name"] : NULL;
            $excusaL_size = (isset($_FILES["excusaL"]) && $_FILES["excusaL"]["name"] != '') ? $_FILES["excusaL"]["size"] : NULL;
            $excusaS_size = (isset($_FILES["excusaS"]) && $_FILES["excusaS"]["name"] != '') ? $_FILES["excusaS"]["size"] : NULL;

            // Verificar el tamaño máximo permitido (en bytes)
            $max_size = 5 * 1024 * 1024; // 5MB

            if ($excusaL_size > $max_size || $excusaS_size > $max_size) {
                echo "<script>alert('Error: El tamaño del archivo excede el límite permitido (5MB).');</script>";
            } else {
                if ($excusaL_file !== NULL && $excusaS_file !== NULL) {
                    $target_directory = "../Archivos/";
                    $target_fileL = $target_directory . basename($excusaL_file);
                    $target_fileS = $target_directory . basename($excusaS_file);

                    // Subir archivos
                    if ((move_uploaded_file($excusaL_tmp_name, $target_fileL)) && (move_uploaded_file($excusaS_tmp_name, $target_fileS))) {
                        // Eliminar archivos anteriores si existen
                        $consulta_archivos = "SELECT excusaL, excusaS FROM registros WHERE ID_Registro = ?";
                        $stmt_archivos = $conexion->prepare($consulta_archivos);
                        $stmt_archivos->bind_param("i", $id_registro);
                        $stmt_archivos->execute();
                        $stmt_archivos->bind_result($excusaL_antiguo, $excusaS_antiguo);
                        $stmt_archivos->fetch();
                        $stmt_archivos->close();

                        if (!empty($excusaL_antiguo) && file_exists($excusaL_antiguo)) {
                            unlink($excusaL_antiguo);
                        }
                        if (!empty($excusaS_antiguo) && file_exists($excusaS_antiguo)) {
                            unlink($excusaS_antiguo);
                        }

                        // Actualizar la base de datos con los nuevos archivos y valores de llegada y salida
                        $consulta_actualizar = "UPDATE registros SET Llegada = ?, Salida = ?, excusaL = ?, excusaS = ? WHERE ID_Registro = ?";
                        $stmt_actualizar = $conexion->prepare($consulta_actualizar);
                        $stmt_actualizar->bind_param("ssssi", $llegada, $salida, $target_fileL, $target_fileS, $id_registro);
                        $stmt_actualizar->execute();

                        echo "<script>alert('Los cambios se han guardado correctamente'); window.location.href = 'consulta.php';</script>";
                    } else {
                        echo "<script>alert('Error al subir los archivos');</script>";
                    }
                } else {
                    // Archivos no enviados, actualizar solo los campos de llegada y salida
                    $consulta_actualizar = "UPDATE registros SET Llegada = ?, Salida = ? WHERE ID_Registro = ?";
                    $stmt_actualizar = $conexion->prepare($consulta_actualizar);
                    $stmt_actualizar->bind_param("ssi", $llegada, $salida, $id_registro);
                    $stmt_actualizar->execute();

                    echo "<script>alert('Los cambios se han guardado correctamente'); window.location.href = 'consulta.php';</script>";
                }
            }
        } else {
            echo "Por favor, complete los campos del formulario.";
        }
    } else {
        echo "<script>window.location.href = 'Index.php';</script>";
    }
    $conexion->close();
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
