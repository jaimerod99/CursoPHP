<?php 
require_once './Models/Persona.php';
session_start();
if(!isset($_SESSION['personas'])){
    $_SESSION['personas']=[];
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
        <title>Lista de personas</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Listado de personas</h1>
        <a href="agregar.php" class="btn">Agregar persona</a>
        <table>
            <thead>
            <th>ID</th>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Género</th>
            <th>Activo</th>
            <th>Observaciones</th>
            <th colspan="2">Acciones</th>
            </thead>
            <tbody>
            <?php
            if(isset($_SESSION['personas'])){
                foreach($_SESSION['personas'] as $key=>$persona){
                    echo "<tr>";
                    echo "<td>".$persona->getId()."</td>";
                    echo "<td>".$persona->getNombre()."</td>";
                    echo "<td>".$persona->getEdad()."</td>";
                    echo "<td>".$persona->getGenero()."</td>";
                    echo "<td>".$persona->getActivoTexto()."</td>";
                    echo "<td>".$persona->getObservaciones()."</td>";
                    echo "<td><a class='btn' href='modificar.php?id={$persona->getId()}'>Modificar</a></td>";
                    echo "<td><a class='btn danger' href='eliminar.php?id={$persona->getId()}'>Eliminar</a></td>";
                    echo "</tr>";

                }
            }
            ?>
                </tbody>
                </table>
    </body>
</html>
