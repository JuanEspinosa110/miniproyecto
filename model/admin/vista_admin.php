<?php
session_start();
require_once("../../coneccion/coneccion.php");
$db = new database;
$con = $db->conectar();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Computos</title>
    <link rel="stylesheet" href="../../controller/css/estilos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>
<body>
    <header class="navbar">
        <div class="logo">
            <i class="bi bi-tools"></i>
            <span>Computos</span>
        </div>
               
    </header>

    <main>
        <h1 class="titulo"> Opciones </h1>
        <div class="categorias">

            <a href="equipos.php" class="categoria">
                <img src="../../controller/IMG/computador.webp  " alt="Equipos">
                <p>Equipos</p>

        </div>
    </main>

    <footer>
    <div class="footer-container">
        <div class="footer-section">
            <h4>Computos Juanes</h4>
            <p>Tu aliado en la tecnologia.</p>
        </div>

        <div class="footer-section">
            <h4>Contacto</h4>
            <p>📞 +57 300 123 4567</p>
            <p>📧 contacto@computosJuanes.com</p>
            <p>📍 cra 8 #11-22, ibague</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© 2025 Computos Juanes. Todos los derechos reservados.</p>
    </div>
</footer>

</body>
</html>