<?php 
session_start();
$nombre=$_SESSION['nombre'];
$satisfaccion=$_SESSION['satisfaccion'];
$comentarios=$_SESSION['comentarios'];
echo "
<h2>Tus datos</h2>
<p>Nombre: $nombre</p>
<p>Satisfaccion: $satisfaccion</p>
<p>$comentarios</p>
<p><a href='reiniciar.php'>Reiniciar</a></p>
";
?>