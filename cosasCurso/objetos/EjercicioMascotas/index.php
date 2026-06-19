<?php
require_once'./Models/Mascotas.php';
session_start();
ini_set("display_errors", 1);
error_reporting(E_ALL);
if (!isset($_SESSION['mascotas'])) {
    $_SESSION['mascotas'] = [];
}
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Listado de mascotas</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Listado de mascotas</h1>
        <a href="agregar.php" class="btn">+Agregar mascota</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Fecha Nacimiento</th>
                    <th>Foto</th>
                    <th>Vacunas</th>
                    <th colspan="2">Acciones</th>
                </tr>
            </thead>

            <?php
            ini_set("display_errors", 1);
            error_reporting(E_ALL);
            if (isset($_SESSION['mascotas'])) {
                foreach ($_SESSION['mascotas'] as $mascota) {
                    echo "<tr>";
                    echo "<td>" . $mascota->getId() . "</td>";
                    echo "<td>" . $mascota->getNombre() . "</td>";
                    echo "<td>" . $mascota->getFechaNacimiento() . "</td>";
                    echo "<td><img src='" . $mascota->getFoto() . "'/></td>";
                    $vacunasAnimal = implode(",", $mascota->getVacunas());
                    echo "<td>" . $vacunasAnimal . "</td>";
                    echo "<td><a class='btn' href='modificar.php?id=" . $mascota->getId() . "'>Modificar</a></td>";
                    echo "<td><a class='btn' href='eliminar.php?id=" . $mascota->getId() . "'>Eliminar</a></td>";

                    echo "</tr>";
                }
            }
            ?>
        </table>
    </body>
</html>
