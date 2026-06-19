<?php
include_once 'config.php';
class Conexion
{
    private $host = DB_HOST;
    private $usuario = DB_USER;
    private $password = DB_PASS;
    private $baseDatos = DB_NAME;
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
                $this->host,
                $this->usuario,
                $this->password,
                $this->baseDatos
            );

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