<?php
require_once'./Models/Alumno.php';
//session_start();
foreach ($_SESSION["alumnos"] as $alumno) {
    echo "<tr>";
    echo"<td>" . $alumno->getId() . "</td>";
    echo"<td>" . $alumno->getNombre() . "</td>";
    echo"<td>" . $alumno->getRol() . "</td>";
    echo"<td>" . $alumno->getEmail() . "</td>";
    echo"<td>" . $alumno->getEdad() . "</td>";
    echo "<td><a class='btn' href='modificar.php?id=" . $alumno->getId() . "'>Modificar</a></td>";
    echo "<td><a class='btn' href='eliminar.php?id=" . $alumno->getId() . "'>Eliminar</a></td>";

    echo "</tr>";
}
?>

