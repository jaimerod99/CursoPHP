<?php
require_once "Conexion.php";

try {
    $db = new Conexion();
    $conn = $db->conectar();

    // Aquí haces tus consultas…
    echo "Conectado correctamente";

    $db->desconectar();

} catch (Exception $e) {
    echo $e->getMessage();
}
?>