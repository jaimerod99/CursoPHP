<?php 
require_once './Models/Persona.php';
require_once './util/Validador.php';
session_start();
if(!empty($_GET)){
    $idMod=$_GET['id'];
     foreach($_SESSION['personas'] as $key=>$persona){
        if($persona->getId()==$idMod){
            $personaModificar=$persona;
        }
    }
}
if($_SERVER["REQUEST_METHOD"]=="POST" && !empty($_POST)){
    $idPersonaM=$_POST['idOculto'];
    $nombrePM=trim($_POST['nombre']);
    $edadPM=$_POST['edad'];
    $generoPM=$_POST['genero'];
    $activoPM=$_POST['activo'] ?? 0;
    $observacionesPM=$_POST['observaciones'];
    if(empty($nombrePM)){
        echo "<script>alert('Nombre vacío');window.location.href='index.php';</script>";
        exit();
    }else if(!Validador::numValidador($edadPM)){
         echo "<script>alert('Edad debe ser mayor que 0 y como máximo 120');window.location.href='index.php';</script>";
        exit();
    }else{
        foreach($_SESSION['personas'] as $key=>$persona){
            if($persona->getId()==$idPersonaM){
                $persona->setEdad($edadPM);
                $persona->setGenero($generoPM);
                $persona->setObservaciones($observacionesPM);

                
            }
        }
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
        <title>Modificar persona</title>
         <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Modificar  persona</h1>
        <form method="POST" action="" class="formulario">
             <input type="text" name="idOculto" hidden value="<?php echo $personaModificar->getId(); ?>">
            <p<<label>Nombre <input type="text" name="nombre" id="nombre" readonly value="<?php echo $personaModificar->getNombre();?>" ></label></p>
            <p><label>Edad <input type="number" name="edad" id="edad" value="<?php echo $personaModificar->getEdad(); ?>" required></label></p>
            <p><label>Genero <select name="genero">
                            <option value="seleccione" disabled >Seleccione</option>
                            <option value="Masculino" <?php echo($personaModificar->getGenero()=="Masculino")?"selected":""?>>Masculino</option>
                            <option value="Femenino" <?php echo($personaModificar->getGenero()=="Femenino")?"selected":""?>>Femenino</option>
                            <option value="Otro" <?php echo($personaModificar->getGenero()=="Otro")?"selected":""?>>Otro</option>

                    </select></label></p>
            <p><label><input type="checkbox" name="activo"  <?php echo($personaModificar->getActivo())?"checked":""?> disabled >Activo</label></p>
            <p><label>Observaciones</p></label> <p><textarea name="observaciones" cols="15" rows="5"><?php echo $personaModificar->getObservaciones();?></textarea></p>
        <button type="submit" class="btn">Enviar</button>
        <button type="reset" class="btn">Limpiar</button>
        <a href="index.php" class="btn">Volver</a>

        </form>
        <?php
        // put your code here
        ?>
       
    </body>
</html>
