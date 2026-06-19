<?php
/**
 * Cookies 401
*/ 

      echo "PRINCIPAL";
      if (isset($_COOKIE['politica'])) echo " -la cookie SI existe";
      else                             echo " -la cookie NO existe";
    
?>
<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\"
       \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
<html xmlns="http://www.w3.org/1999/xhtml">
  <title>Cookies entre páginas</title>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title> Cookies.POLITICA DE COOKIES</title>
  <link href="ejercicios.css" rel="stylesheet" type="text/css" title="Color" />
</head>

<body>
<h1>Cookies</h1>          

           <form method="POST" action="cookies401aceptar.php">
           <p>¿Aceptas las cookies de este sistio web?</p>
           <button type="submit" name="aceptar_cookies">Acepto cookies</button>
          </form>    
       
</body>
</html>

