<?php
require_once'./Models/Persona.php';
require_once'./Util/Validacion.php';
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
if (!isset($_SESSION['personas'])) {
    header('Location:index.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === "POST" && !empty($_POST)) {
    $nombreP = trim($_POST['nombre']);
    $edadP = $_POST['edad'];
    $generoP = $_POST['genero'] ?? 'otro';
    $activoP = $_POST['activo'] ?? 0;
    $observaciones = $_POST['observaciones'];
   // Procesar la imagen
    $rutaFoto = "";
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
        $directorioFotos = './uploads/';
        
        // Crear directorio si no existe
        if (!is_dir($directorioFotos)) {
            mkdir($directorioFotos, 0777, true);
        }
        
        // Generar nombre único para la imagen
        $extension = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = uniqid() . '.' . $extension;
        $rutaDestino = $directorioFotos . $nombreArchivo;
        
        // Mover el archivo
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaDestino)) {
            $rutaFoto = $rutaDestino;
        }
    }
    if (empty($nombreP)) {
        echo "<script>alert('Nombre vacío');window.location.href='index.php';</script>";
        exit();
    } else if (!Validacion::validarNum($edadP)) {
        echo "<script>alert('Edad errónea');window.location.href='index.php';</script>";
        exit();
    } else {
        $nuevaPersona = new Persona($nombreP, $edadP, $generoP, $activoP, $observaciones,$rutaFoto);
        array_push($_SESSION['personas'], $nuevaPersona);
        
        header('Location:index.php');
        exit();
        echo $archivo['tmp_name'];
        //print_r($archivo);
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
        <title>Agregar Persona</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <form method="POST" action="" enctype="multipart/form-data">
            <li><label for="nombre">Nombre<input type="text" name="nombre" id="nombre"></label></li>
            <li><label for="edad">Edad <input type="number" name="edad" id="edad"</label></li>
            <li><label for="genero">Genero<select name="genero">
                        <option value="seleccione" readonly disabled>Seleccione</option>
                        <option value="masculino">masculino</option>
                        <option value="femenino">femenino</option>
                        <option value="otro">otro</option>
                    </select></label></li>
            <li><input type="checkbox" name="activo" id="activo"><label for="activo">Activo</label></li>
            <li><label for="observaciones">Observaciones<textarea id="observaciones" name="observaciones"></textarea></label></li>
            <input type="file" name="archivo">

            <button type="submit" name="guardar">Guardar</button>
            <button type="reset" name="limpiar">Limpiar</button>

        </form>
        
        <a href="index.php">Volver</a> 
    </body>
</html>
