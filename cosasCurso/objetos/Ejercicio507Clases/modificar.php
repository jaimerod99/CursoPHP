<?php 
require_once './Models/Libro.php';
session_start();
if(!empty($_GET)){
    $tituloModificar=$_GET['titulo'];

       foreach($_SESSION['arraylibros'] as $key=>$libro){
        if($libro->getTitulo()==$tituloModificar){
            $libromodificar=$libro;        
            break;
          
        }
    }

}
//viene por post modifico el objeto
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $tituloMod=$_POST['titulo'];
    $autorMod=$_POST['autor'];
    $anioMod=$_POST['anio'];
    //otra opción con nuevo libro
    //$libronew=new Libro($tituloMod,$autor,$anio);
  foreach($_SESSION['arraylibros'] as $key=>$libro){
        if($libro->getTitulo()==$tituloMod){
            $libro->setAutor($autorMod);
            $libro->setAnio($anioMod);
            break;
            
          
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
        <title>MODIFICAR LIBROS</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
              <h1>Modificar Libro</h1>
        <form method="POST" action=''>
            <p><label>Titulo</label></p>
       <input type="text" name="titulo" readonly value="<?php echo $libromodificar->getTitulo(); ?>">
            <p><label>Autor</label></p>
       <input type="text" name="autor" required value="<?php echo $libromodificar->getAutor(); ?>">
            <p><label>Año</label></p>    
       <input type="text" name="anio" required value="<?php echo $libromodificar->getAnio(); ?>">
       <div>
           <br>
       <button type="submit" >Enviar</button>
       </div>
        </form>
     
                <a href='index.php' class='btn'>Volver</a>
    </body>
</html>
