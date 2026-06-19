<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>
<?php
include './Model/Libro.php';
$url = "https://potterhead-api.vercel.app/api/books";
$response = file_get_contents($url);
$arrayLibros = [];
?>
<!DOCTYPE html>
<html>
    <head>
        <title>ACCESO API</title>
    </head>
    <body>
        <h2>Libros Harry Potter</h2>
        <table border>
            <tbody>
                <tr>
                    <td>Serial</td>
                    <td>Titulo</td>
                    <td colspan="3">Summary</td>
                    <td>Release_date</td>
                    <td>Dedication</td>
                    <td>Pages</td>
                    <td>Cover</td>
                    <td>Wiki</td>

                </tr>

                <?php
                if ($response === false) {
                    echo "Error al obtener datos de la API.";
                } else {
                    $data = json_decode($response, true);

                    if (isset($data)) {
                        
                        foreach ($data as $libro) {
                            $libroCreado = new Libro($libro);
                            array_push($arrayLibros, $libroCreado);
                        }
                        foreach ($arrayLibros as $libro) {
                            echo "<tr>";
                            echo "<td>" . $libro->getSerial() . "</td>";
                            echo "<td>" . $libro->getTitle() . "</td>";
                            echo "<td colspan='3'>" . $libro->getSummary() . "</td>";
                            echo "<td>" . $libro->getRelease_date() . "</td>";
                            echo "<td>" . $libro->getDedication() . "</td>";
                            echo "<td>" . $libro->getPages() . "</td>";
                            echo "<td><img style='height:250px;width:250px;' src='" . $libro->getCover() . "'></td>";
                            echo "<td>" . $libro->getWiki() . "</td>";

                            echo "</tr>";
                        }
                    } else {
                        echo "No se pudieron obtener los datos.";
                    }
                }
                ?>
            </tbody>
        </table>
    </body>
</html>