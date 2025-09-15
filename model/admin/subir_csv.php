<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir CSV</title>
    <link rel="stylesheet" href="../../controller/css/estilos_form.css">
</head>
<body>

    <form action="recibe_csv.php" method="post" enctype="multipart/form-data">
        <h2>Subir archivo CSV</h2>

        <label for="archivo">Selecciona archivo CSV:</label>
        <input type="file" name="archivo" id="archivo" accept=".csv" required>

        <div class="buttons">
            <button type="submit" name="subir">Cargar</button>
        </div>
    </form>

</body>
</html>
