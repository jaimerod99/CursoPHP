<?php
require_once './Models/Persona.php';
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
if (!isset($_SESSION['personas'])) {
    $_SESSION['personas'] = [];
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
        <title></title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <h1>Listado de Personas</h1>
        <a href="agregar.php" class="btn">+ Nueva Persona</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Género</th>
                    <th>Activo</th>
                    <th>Observaciones</th>
                    <th>Foto</th>
                    <th colspan="2">Acciones</th>

                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_SESSION['personas'])) {
                    foreach ($_SESSION['personas'] as $key => $persona) {
                        echo "<tr>";
                        echo "<td>" . $persona->getId() . "</td>";
                        echo "<td>" . $persona->getNombre() . "</td>";
                        echo "<td>" . $persona->getEdad() . "</td>";
                        echo "<td>" . $persona->getGenero() . "</td>";
                        echo "<td>" . $persona->getActivoTexto() . "</td>";
                        echo "<td>" . $persona->getObservaciones() . "</td>";
                        // Mostrar la foto
                        $foto = $persona->getFoto();
                        if (!empty($foto) && file_exists($foto)) {
                            echo "<td><img src='" . $foto . "' class='foto-tabla' alt='Foto'></td>";
                        } else {
                            echo "<td><div class='sin-foto'>Sin foto</div></td>";
                        }
                        echo "<td><a class='btn' type='button' href='modificar.php?id=" . $persona->getId() . "'>Modificar</a></td>";
                        echo "<td><a class='btn' type='button' href='eliminar.php?id=" . $persona->getId() . "'>Eliminar</a></td>";

                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </body>
</html>
