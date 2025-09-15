<?php
session_start();
require_once("../coneccion/coneccion.php");

$db = new Database();

$con = $db->conectar();


if ($_POST["inicio"]) {
    $documento = $_POST["documento"];
    $contrasena = htmlentities(addslashes(($_POST["contrasena"])));

    $sql = $con -> prepare("SELECT * FROM usuarios WHERE documento = '$documento'  AND contrasena = '$contrasena' ");
    $sql->execute();
    $_fila = $sql->fetch();

    if ($_fila) {

        $_SESSION['documento'] = $fila['documento'];
        $_SESSION['tipo'] = $_fila['id_rol'];

        if ($_SESSION['tipo'] == 1) {
            header("Location: ../model/admin/vista_admin.php");
        }

    }

    else {
        echo "<script>alert('Usuario o contraseña incorrectos');</script>";
    }

}
