<?php
/**
 * Cookies 302
*/ 
// function recoge($var)
// {
//     $tmp = (isset($_REQUEST[$var])) ? trim(strip_tags($_REQUEST[$var])) : '';
//     $tmp = str_replace('&', '&amp;',  $tmp);
//     $tmp = str_replace('"', '&quot;', $tmp);
//     return $tmp;
// }
if($_SERVER["REQUEST_METHOD"]==="GET"){
  $color  = $_GET['color'];
// Si se envía un color se crea la cookie
  if (($color=='rojo') || ($color=='azul') || ($color=='verde')) {
  $caducidad=time()+(60*60*24*365);
  setcookie('cookieColor', $color,$caducidad);
}}
else 
	{
    // Si se envía el color ninguno se destruye la cookie
		if ($color=='ninguno') {
      setcookie ("cookieColor", "", time() - 3600);		
    } 
		// Si no se envía ningún color se mira si hay cookie con un color
		else {
      if (isset($_COOKIE['cookieColor'])==true)   $color = $_COOKIE['cookieColor'];
    }
	}

?>
<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\"
       \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title>Selección de colores (selección). Cookies.</title>
  <link href="ejercicios.css" rel="stylesheet" type="text/css" title="Color" />
</head>

<body>
<h1>Selección de colores (selección)</h1>

<?php
if ($color=='') print "<p>No se ha elegido ningún color.</p>\n";
else 		print "<p>Se ha elegido el color $color.</p>\n";
?>
<p>Cambio de color: 
  <a href="<?php echo $_SERVER['PHP_SELF']; ?>?color=rojo">Rojo</a> -
  <a href="<?php echo $_SERVER['PHP_SELF']; ?>?color=azul">Azul</a> -
  <a href="<?php echo $_SERVER['PHP_SELF']; ?>?color=verde">Verde</a> -
  <a href="<?php echo $_SERVER['PHP_SELF']; ?>?color=ninguno">Ninguno</a>.
</p><a href="cookies402resul.php">Ir a otra página para comprobar la cookie</a></p>
</body>
</html>

