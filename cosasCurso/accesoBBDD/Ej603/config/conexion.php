<?php
require_once __DIR__ . '/config.php';
class Conexion
{
    private $conexion;

    /**
     * Establecer la conexion
     */
    public function conectar()
    {
        // Forzar MySQLi a lanzar excepciones
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conexion = new mysqli(
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME);

            $this->conexion->set_charset("utf8mb4");

            return $this->conexion;

        } catch (mysqli_sql_exception $e) {

            throw new Exception("Error al conectar a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Cierra la conexión 
     */
    public function desconectar()
    {
        if ($this->conexion) {
            $this->conexion->close();
            $this->conexion = null;
        }
    }
}
?>
