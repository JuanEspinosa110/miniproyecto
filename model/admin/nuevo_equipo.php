<?php
require_once("../../coneccion/coneccion.php");
$db = new Database();
$con = $db->conectar();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo_compu = $_POST['codigo_compu'];
    $documento = $_POST['documento'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $estado = $_POST['estado'];
    $observaciones = $_POST['observaciones'];


    $query = $con->prepare("INSERT INTO equipos (codigo_compu, documento, marca, modelo, id_estado, observaciones) VALUES (?, ?, ?, ? , ?, ?)");
    $query->execute([$codigo_compu, $documento, $marca, $modelo, $estado, $observaciones]);

    echo "<script>alert('Equipo agregado correctamente'); window.close();</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuevo Equipo</title>
  <link rel="stylesheet" href="../../controller/css/estilos.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
  <h2>Agregar Equipo</h2>
  <form method="POST">
    <label>CODIGO:</label><br>
    <input type="varchar" name="codigo_compu" required><br><br>

    <label>Documento:</label><br>
    <input type="int" name="documento" required><br><br>

    <label>Marca:</label><br>
    <input type="varchar" name="marca" required><br><br>

    <label>Modelo:</label><br>
    <input type="varchar" name="modelo" required><br><br>

    <label>Estado:</label><br>
    <input type="int" name="estado" required><br><br>  

    <label>Observaciones:</label><br>  
    <input type="text" name="observaciones" required><br><br>

    <button type="submit">Guardar</button>
  </form>
</body>
</html>
