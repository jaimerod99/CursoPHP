<?php

require_once'./Models/Alumno.php';

class funciones {

    //put your code here
    public static function filtrarRol($array, $rol) {
        foreach ($array as $alumno) {
            if (strtolower($rol)  == $alumno->getRol()) {
               
            funciones::escribirLinea($alumno);
            }
        }
    }
     public static function verTabla($array) {
        foreach ($array as $alumno) {
          
            funciones::escribirLinea($alumno);
            
        }
    }
    public static function escribirLinea($alumno){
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
    
}
