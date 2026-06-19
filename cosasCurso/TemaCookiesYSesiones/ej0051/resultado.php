<?php 
if($_SERVER['REQUEST_METHOD']==="POST"){
    session_start();
    $_SESSION['nombre']=$_POST['nombre'];
    $_SESSION['satisfaccion']=$_POST['satisfaccion'];
    $_SESSION['comentarios']=$_POST['comentarios'] ?? 'sin comentarios';
}else{
    header('Location:encuesta.php');
}
echo "
<h1>Encuesta enviada satisfactoriamente</h1>
<a href='resumen.php'>Ver resumen</a>";
?>