<?php
require_once'./Models/Persona.php';
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
if (!empty($_GET)) {
    $idEliminar = $_GET['id'];
    foreach ($_SESSION['personas'] as $key => $persona) {
        if ($persona->getId() == $idEliminar) {
            $personaEliminar = $persona;
        }
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $idEl = $_POST['idOculto'];
    if ($_POST['accion'] == "eliminar") {
        foreach ($_SESSION['personas'] as $key => $persona) {
            if ($persona->getId() == $idEl) {
                unset($_SESSION['personas'][$key]);
                $_SESSION['personas'] = array_values($_SESSION['personas']);
                header('Location:index.php');
                exit();
            }
        }
    } else if ($_POST['accion'] == "cancelar") {
        header('Location:index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <h2>¿Seguro desea eliminar a <?php echo $personaEliminar->getNombre(); ?> ? </h2>
        <form method="POST" action="">
            <input type="text" id="idOculto" name="idOculto" value="<?php echo $personaEliminar->getId(); ?>">
            <button type="submit" name="accion" value="eliminar">Si, eliminar</button>
            <button type="submit" name="accion" value="cancelar">Cancelar</button>
        </form>
        <a href="index.php">Volver</a> 
    </body>
</html>
