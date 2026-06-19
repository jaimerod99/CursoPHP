<?php
include 'abrirconexion2.php';
$sql="CREATE TABLE perro (   id INT(2) PRIMARY KEY, 
                         nombre VARCHAR(10) NOT NULL, 
                         dueno VARCHAR(10))";
                        
if ($miconn->query($sql)===TRUE){
    echo "La tabla se ha creado satisfactoriamente";
}
else {
    echo "Ha habido un error al crear la tabla " .$miconn->error; 
}
?>
