<?php
require_once'./Models/Mascotas.php';
require_once'./util/Validacion.php';
session_start();
ini_set("display_errors", 1);
error_reporting(E_ALL);
if(!isset($_SESSION['mascotas'])){
    header('Location:index.php');
    exit();
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST)) {
 
    $nombreM = trim($_POST['nombre']);
    $fechaM = $_POST['fecha'];
    $rabiaM = $_POST['rabia'] ?? 0;
    $parvovirusM = $_POST['parvovirus'] ?? 0;
    $moquitoM = $_POST['moquito'] ?? 0;
    $archivo=$_FILES['archivo']?? "sin foto";
    //echo $rabiaM;
    //echo $parvovirusM;
    if (!Validacion::validarNombre2($nombreM)) {
        echo "<script>alert('Nombre erróneo');window.location.href='index.php';</script>";
        exit();
    } 
    if (!Validacion::validarFecha($fechaM)) {
        echo "<script>alert('Fecha errónea');window.location.href='index.php';</script>";
        exit();
    }
   
        //archivo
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
         $arrayVacunasMascota=[];
        if ($rabiaM == 'on') {
           array_push($arrayVacunasMascota,"Rabia");
        }
        if($parvovirusM=='on'){
           array_push($arrayVacunasMascota,"Parvovirus"); 
        }
        if($moquitoM=='on'){
            array_push($arrayVacunasMascota,"Moquito"); 
        }
        $nuevaMascota=new Mascotas($nombreM,$fechaM,$rutaFoto,$arrayVacunasMascota);
        array_push($_SESSION['mascotas'],$nuevaMascota);
        header('Location:index.php');
        exit();
    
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
        <title>Agregar Mascota</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <form method="POST" action="" enctype="multipart/form-data">
            <p><label>Nombre: </label><input type="text" name="nombre" id="nombre"></p>
            <p><label>Fecha de nacimiento: </label><input type="date" name="fecha" id="fecha"></p>
            <p><label>Foto: </label><input type="file" name="archivo" id="archivo"></p>
            <p><label>Vacunas: </label><input type="checkbox" name="rabia" id="rabia">rabia
                <input type="checkbox" name="parvovirus" id="parvovirus">parvovirus
                <input type="checkbox" name="moquito" id="moquito">moquitlo</p>





            <button type="submit" name="accion" value="enviar">Alta</button>
        </form>

        <a href="index.php" class="btn">Volver</a>
    </body>
</html>
