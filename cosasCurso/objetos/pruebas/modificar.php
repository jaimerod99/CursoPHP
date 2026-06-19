<?php 
require_once'./Models/Persona.php';
require_once'./Util/Validacion.php';
session_start();
ini_set('display_errors',1);
error_reporting(E_ALL);
if(!empty($_GET)){
    $idMod=$_GET['id'];
    foreach($_SESSION['personas'] as $key=>$persona){
        if($persona->getId()==$idMod){
            $personaMod=$persona;
        }
    }
}
if($_SERVER["REQUEST_METHOD"]==="POST" && !empty($_POST)){
    $idModificar=$_POST['idOculto'];
    $generoM=$_POST['generoM'];
    $activoM=$_POST['activoM']?? 0;
    $observacionesM=$_POST['observacionesM'];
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
  
    foreach($_SESSION['personas'] as $persona){
        if($idModificar==$persona->getId()){
            $persona->setActivo($activoM);
            $persona->setGenero($generoM);
            $persona->setObservaciones($observacionesM);
            $persona->setFoto($rutaFoto);
        }
    }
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
        <title></title>
    </head>
    <body>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="text" name="idOculto" id="idOculto" hidden value="<?php echo $personaMod->getId();?>">
            <li><label for="nombre">Nombre<input type="text" name="nombreM" id="nombre" disabled readonly value="<?php echo $personaMod->getNombre(); ?>"></label></li>
            <li><label for="edad">Edad <input type="number" name="edadM" id="edad" disabled readonly value="<?php echo $personaMod->getEdad(); ?>"</label></li>
            <li><label for="genero">Genero<select name="generoM">
                        <option value="seleccione" readonly disabled>Seleccione</option>
                        <option value="masculino" <?php echo($personaMod->getGenero()=="masculino")?"selected":""  ;?>>masculino</option>
                        <option value="femenino"  <?php echo($personaMod->getGenero()=="femenino")?"selected":""  ;?>>femenino</option>
                        <option value="otro"  <?php echo($personaMod->getGenero()=="otro")?"selected":""  ;?>>otro</option>
                    </select></label></li>
            <li><input type="checkbox" name="activoM" id="activo"  <?php echo($personaMod->getActivo())?"checked":""  ;?>><label for="activo">Activo</label></li>
            <li><label for="observaciones">Observaciones<textarea id="observaciones" name="observacionesM" ><?php echo $personaMod->getObservaciones(); ?></textarea></label></li>
                <input type="file" name="archivo">
            <button type="submit" name="accion" value="eliminar">Guardar</button>
            <button type="reset">Limpiar</button>

        </form>

        <a href="index.php">Volver</a> 
    </body>
</html>
