<?php
require_once'./Models/Alumno.php';
require_once'./util/funciones.php';
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!isset($_SESSION['alumnos'])) {
    $_SESSION['alumnos'] = [];
}
?>

<html>
    <head>
        <meta charset="UTF-8">
        <title>Listado de alumnos</title>
        <link rel="stylesheet" href="./css/estilos.css">
    </head>
    <body>
        <a href="crear.php" class="btn">Crear alumno</a>
        <h1>Listado de alumnos</h1>
        <form method="POST" action="">
            <input type="search" name="buscar" id="buscar" placeholder="Buscar por rol">
            <button type="submit" name="accion" value="enviar" class="btn">Ver resultados</button>
            <button type="submit" name="accion" value="verTodos" class="btn">Ver todos</button>

        </form>
        <table>
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Nombre</td>
                    <td>Rol</td>
                    <td>Email</td>
                    <td>Edad</td>
                    <td colspan="2">Acciones</td>

                </tr>
            </thead>
            <tbody>

                <?php
                if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST)) {
                    if ($_POST['accion'] == "enviar") {
                        $rolFiltrado = $_POST['buscar'];

                        funciones::filtrarRol($_SESSION['alumnos'], $rolFiltrado);
                    } else if ($_POST['accion'] == "verTodos") {
                        funciones::verTabla($_SESSION['alumnos']);
                    }
                } else {
                    if (!empty($_SESSION['alumnos'])) {
                        funciones::verTabla($_SESSION['alumnos']);
                    }
                }
                ?>
            </tbody>
        </table>
    </body>
</html>
