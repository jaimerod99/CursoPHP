<?php 
session_start();
foreach($_SESSION['visitantes'] as $visitante){
    echo "<p>$visitante</p>";
}
echo "<a href='index.php'>Volver</a>";
?>