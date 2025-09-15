<?php
include("../../coneccion/coneccion.php");
$db = new Database();
$con = $db->conectar();

if (isset($_FILES['archivo']['tmp_name'])) {
    $archivo = $_FILES['archivo']['tmp_name'];
    $nombre = $_FILES['archivo']['name'];

    // Validar extensión
    $ext = pathinfo($nombre, PATHINFO_EXTENSION);
    if ($ext !== 'csv') {
        die("Error: El archivo debe ser CSV");
    }

    // Abrir archivo
    if (($handle = fopen($archivo, "r")) !== false) {
        $fila = 0;
while (($data = fgetcsv($handle, 1000, ";")) !== false) {
    $fila++;

    // Saltar encabezado
    if ($fila == 1) continue;

    // Saltar filas vacías o incompletas
    if (count($data) < 6) continue;

    $codigo_compu  = trim($data[0]);
    $documento     = trim($data[1]);
    $marca         = trim($data[2]);
    $modelo        = trim($data[3]);
    $id_estado     = trim($data[4]);
    $observaciones = trim($data[5]);

    // Verificar si el documento existe en usuarios
$sql_check = "SELECT COUNT(*) FROM usuarios WHERE documento = :documento";
$stmt_check = $con->prepare($sql_check);
$stmt_check->bindParam(':documento', $documento);
$stmt_check->execute();
$existe = $stmt_check->fetchColumn();

if ($existe == 0) {
    // Insertar usuario "placeholder"
    $sql_usuario = "INSERT INTO usuarios (documento, nombre, apellido, telefono, email, contrasena, id_rol, id_estado) 
                    VALUES (:documento, 'Desconocido', 'N/A', '', '', '', 2, 1)";
    $stmt_usuario = $con->prepare($sql_usuario);
    $stmt_usuario->bindParam(':documento', $documento);
    $stmt_usuario->execute();
}

    // Insertar en BD
    $sql = "INSERT INTO equipos (codigo_compu, documento, marca, modelo, id_estado, observaciones)
            VALUES (:codigo_compu, :documento, :marca, :modelo, :id_estado, :observaciones)";
    $stmt = $con->prepare($sql);
    $stmt->bindParam(':codigo_compu', $codigo_compu);
    $stmt->bindParam(':documento', $documento);
    $stmt->bindParam(':marca', $marca);
    $stmt->bindParam(':modelo', $modelo);
    $stmt->bindParam(':id_estado', $id_estado);
    $stmt->bindParam(':observaciones', $observaciones);
    $stmt->execute();
 }
        fclose($handle);
        echo "Archivo cargado correctamente.";
    } else {
        echo "Error al abrir el archivo.";
    }
} else {
    echo "No se recibió ningún archivo.";
}
?>
