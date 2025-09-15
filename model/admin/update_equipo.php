<?php
include("../../coneccion/coneccion.php");
$db = new Database();
$con = $db->conectar();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo_compu = $_POST['codigo_compu'];
    $documento = $_POST['documento'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $id_estado = $_POST['id_estado'];
    $observaciones = $_POST['observaciones'];

    if (isset($_POST['actualizar'])) {
        $sql = "UPDATE equipos 
                SET documento='$documento', marca='$marca', modelo='$modelo', 
                    id_estado = '$id_estado', observaciones = '$observaciones' 
                WHERE codigo_compu ='$codigo_compu'";
        $con->exec($sql);
        echo "Equipo actualizado correctamente";
    }

    if (isset($_POST['eliminar'])) {
        $sql = "DELETE FROM equipos WHERE codigo_compu = '$codigo_compu'";
        $con->exec($sql);
        echo "Equipo eliminado correctamente";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Equipos</title>
    <link rel="stylesheet" href="../../controller/css/estilos.css">
</head>
<body>

    <form method="POST">
        <h2>Gestión de Equipos</h2>

        <label>CODIGO:</label>
        <input type="text" name="codigo_compu" required>

        <label>Documento:</label>
        <input type="text" name="documento" required>

        <label>Marca:</label>
        <input type="text" name="marca" required>

        <label>Modelo:</label>
        <input type="text" name="modelo" required>

        <label>Estado:</label>
        <input type="text" name="id_estado" required>

        <label>Observaciones:</label>
        <input type="text" name="observaciones" required>
        
        <div class="buttons">
            <button type="submit" name="actualizar">Actualizar</button>
            <button type="submit" name="eliminar">Eliminar</button>
        </div>
    </form>

</body>
</html>

