<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ficheros</title>
</head>
<body>
  <h2>Leer un fichero</h2>

  <?php
$mifichero = fopen("files/webdictionary.txt", "r") or die("No puede abrir!");
// Output one line until end-of-file
while(!feof($mifichero)) {
  echo fgets($mifichero) . "<br>";
}
fclose($mifichero);
?>


</body>
</html>
