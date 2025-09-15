<?php
session_start();
require_once("../../coneccion/coneccion.php");
$db = new database;
$con = $db->conectar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipos</title>
    <link rel="stylesheet" href="../../controller/css/estilos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
  
  <header class="navbar_user">
    <div class="logo_user">Computos</div>
    <nav class="nav-links_user">
      <a href="vista_admin.php">Inicio</a>
    </nav>
    <div class="nav-actions_user">
      <i class="bi bi-person-circle"></i>
    </div>
  </header>

  
  <main class="container_user">
    <h1>Equipos</h1>

    <div class="actions-bar_user">
    <td>
        <a href="nuevo_equipo.php" 
            onclick="window.open(this.href, '', 'width=700,height=500,toolbar=NO'); return false;">
            <button type="button" class="btn btn-success">NUEVO EQUIPO</button>
        </a>
    </td>

    <td>
        <a href="subir_csv.php" 
            onclick="window.open(this.href, '', 'width=700,height=500,toolbar=NO'); return false;">
            <button type="button" class="btn btn-success">SUBIR CSV</button>
        </a>
    </td>

</button>

    <table class="tabla-azul">
        <thead>
        <tr>
            <th>Codigo</th>
            <th>documento</th>
            <th>marca</th>
            <th>modelo</th>
            <th>id_estado</th>
            <th>observaciones</th>

        </tr>
        </thead>

        <tbody>
        <?php
        // Traemos proveedores y unimos con estado (si tienes tabla estado)
        $sql = $con->prepare("SELECT eq.codigo_compu, eq.documento, eq.marca, eq.modelo, eq.id_estado, eq.observaciones 
                              FROM equipos eq     
                              INNER JOIN estado e ON eq.id_estado = e.id_estado");
        $sql->execute();
        $resultado1 = $sql->fetchAll(PDO::FETCH_ASSOC);

        foreach ($resultado1 as $resul) {
        ?>
            <tr>
                <td><?php echo $resul['codigo_compu'] ?></td>
                <td><?php echo $resul['documento'] ?></td>
                <td><?php echo $resul['marca'] ?></td>
                <td><?php echo $resul['modelo'] ?></td>
                <td><?php echo $resul['id_estado'] ?></td>
                <td><?php echo $resul['observaciones'] ?></td>
                <td>
                  <a href="update_equipo.php?id=<?php echo $resul['codigo_compu']; ?>" 
                    onclick="window.open(this.href, '', 'width=700,height=500,toolbar=NO'); return false;">
                    <button type="button" class="btn btn-danger">ACTUALIZAR/ELIMINAR</button>
                  </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
  </main>
</body>
</html>