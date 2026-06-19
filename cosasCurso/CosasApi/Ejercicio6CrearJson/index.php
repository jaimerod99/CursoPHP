<?php
class Libro {
    public $titulo;
    public $autor;
    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }
}
$libro1 = new Libro("Cien años de soledad", "Gabriel García Márquez");
$libro2 = new Libro("El Quijote", "Miguel de Cervantes");
$libro3 = new Libro("1984", "George Orwell");
$datos = [];
$datos[] = $libro1; // Añadir cada objeto
$datos[] = $libro2;
$datos[] = $libro3;
// 1. Reindexar el array para limpiar los índices
$datosLimpio = array_values($datos);

// 2. Convertir de array asociativo a JSON
$json = json_encode($datosLimpio,JSON_PRETTY_PRINT |JSON_UNESCAPED_UNICODE);
$error = json_last_error();

// 3.Verificar errores antes de escribir el archivo
if ($error === JSON_ERROR_NONE) {
		file_put_contents('libros.json', $json);
		echo "JSON escrito";
} else {
		echo "Error al convertir a JSON: " . json_last_error_msg();
}

?>
