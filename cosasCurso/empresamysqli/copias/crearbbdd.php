<?php
$servername = "127.0.0.1";
$user = "root";
$password = "";
//puerto 3306
        //Crear la conexion
        //SIN DECIRLE LA BASE DE DATOS PORQUE LA VAMOS A CREAR
        $miconn = new mysqli($servername, $user, $password);
        // Check connection
        if ($miconn->connect_error) {
            die("Falla la conexion: " . $miconn->connect_error );
           
        }
        
        else {
            //OK
            echo "Exito en la conexion"."<br>";
        }   
        echo $miconn->host_info ."<br>";

        //CREAR LA BASE DE DATOS
        $database = "prueba2";
        $sql="CREATE DATABASE IF NOT EXISTS " .$database;
        if ($miconn->query($sql)===TRUE){
            echo "La base de datos se ha creado satisfactoriamente";
        }
        else {
            echo "Ha habido un error al crear la Base de Datos " .$database ." " .$miconn->error; 
        }
?>
