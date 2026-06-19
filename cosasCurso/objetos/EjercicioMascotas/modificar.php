<?php
require_once'./Models/Mascotas.php';
require_once'./util/Validacion.php';
session_start();
if (!empty($_GET)) {
    $idModificar = $_GET['id'];
    foreach ($_SESSION['mascotas'] as $mascota) {
        if ($mascota->getId() == $idModificar) {
            $mascotaMod = $mascota;
        }
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $idMod=$_POST['idOculto'];
    $nombreM = $_POST['nombre'];
    $edadM = $_POST['edad'];
    $archivo = $_FILES['archivo'] ?? "sin foto";
    $rabiaM = $_POST['rabia'] ?? 0;
    $parvovirusM = $_POST['parvovirus'] ?? 0;
    $moquitoM = $_POST['moquito'] ?? 0;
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
        foreach($_SESSION['mascotas'] as $key=>$mascota){
            if($mascota->getId()==$idMod){
                
            }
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
        <title>Modificar Mascota</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <form method="POST" action="" enctype="multipart/form-data">
            <p><label>ID</label><input type="text" name="idOculto" id="idOculto" value="<?php echo $mascotaMod->getId(); ?>"></p>
            <p><label>Nombre: </label><input type="text" name="nombre" id="nombre" value="<?php echo $mascotaMod->getNombre(); ?>"></p>
            <p><label>Fecha de nacimiento: </label><input type="date" name="fecha" id="fecha" value="<?php echo $mascotaMod->getFechaNacimiento(); ?>"></p>
            <p><label>Foto: </label><input type="file" name="archivo" id="archivo" value="<?php echo $mascotaMod->getFoto(); ?>"></p>
            <p><label>Vacunas: </label><input type="checkbox" name="rabia" id="rabia" <?php echo(in_array("Rabia", $mascotaMod->getVacunas()) ? "checked" : ""); ?>>rabia
                <input type="checkbox" name="parvovirus" id="parvovirus" <?php echo((in_array("Parvovirus", $mascotaMod->getVacunas()) == true) ? "checked" : ""); ?>>parvovirus
                <input type="checkbox" name="moquito" id="moquito" <?php echo((in_array("Moquito", $mascotaMod->getVacunas()) == true) ? "checked" : ""); ?> >moquitlo</p>

            <button type="submit" name="accion" value="enviar">Modificar</button>
        </form>

        <a href="index.php" class="btn">Volver</a>
    </body>
</html>
