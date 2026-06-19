<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ficheros</title>
</head>
<body>
  <h2>Leer un fichero</h2>

  <?php
	$mifichero = fopen("files/webdictionary.txt", "r") or die("No es posible abrirlo!");
	echo fread($mifichero,filesize("files/webdictionary.txt"));
	fclose($mifichero);
  ?>

</body>
</html>
