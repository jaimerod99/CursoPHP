<?php 
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $fichero=$_FILES['fichero'];
    $nombre=$_FILES['fichero']['name'];
    $tipo=$_FILES['fichero']['type'];
    $tamano=$_FILES['fichero']['size'];
    if(strcmp($tipo,"application/pdf")==1){
    echo "<p>Archivo no permitido</p>";
    }else{
    print_r($fichero);
    echo "<p>$nombre</p>";
    echo "<p>$tipo</p>";
    echo "<p>$tamano</p>";

    }
        echo "<a href='index.php'>Volver al index</a>";
}

?>