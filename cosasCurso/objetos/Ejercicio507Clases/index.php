<?php
require_once './Models/Libro.php';
session_start();
//variable de session
if (!isset($_SESSION['arraylibros'])) {
    $_SESSION['arraylibros'] = [];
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
        <title>CRUD LIBROS</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Listado de los libros</h1>
        <a class='btn' href='agregar.php'>Alta Producto</a>
        <table>
            <thead>
                <tr>
                    <th>Titulo</th>
                    <th>Autor</th>
                    <th>Año</th>
                    <th colspan='2'>Acciones</th>
                </tr>
            </thead>
            <!--Linead de las tablas dinámicas, recorremos $session y por cada registro una línea -->

            <?php
            foreach($_SESSION['arraylibros'] as $indice => $libro){
                echo "<tr>";
                echo "<td>{$libro->getTitulo()}</td>";
                echo "<td>{$libro->getAutor()}</td>";
                echo "<td>{$libro->getAnio()}</td>";
                
                echo "<td><a class='btn' href='modificar.php?titulo={$libro->getTitulo()}'>Modificar Producto</a></td>";
                echo "<td><a class='btn' href='eliminar.php?titulo={$libro->getTitulo()}'>Eliminar Producto</a></td>";
                
                echo "</tr>";
            }
            ?>
        </table>
    </body>
</html>
