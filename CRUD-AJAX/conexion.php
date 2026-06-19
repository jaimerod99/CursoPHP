<?php 
$host="localhost";
$usuario="root";
$password="root";
$port="13306";
$dbname="crud-mvc";
$conexion=new mysqli($host,$usuario,$password,$port,$dbname);
if($conexion->connect_error){
    die("conexión fallida ". $conexion->connect_error);
}
?>