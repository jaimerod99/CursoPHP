<?php
/**
 * Cookies 401
*/ 
    if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        //borrar cookie
        setcookie('politica', '', time()-3600);  
        echo '<p>Cookie borrada</p>'; 
    }
?>
<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\"
       \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title> Cookies.POLITICA DE COOKIES</title>
  <link href="ejercicios.css" rel="stylesheet" type="text/css" title="Color" />
</head>

<body>
<h1>Cookies</h1>       
   <p> Cookie borrada</p>
   <a href="cookies401.php">Volver al principal</a>    
</body>
</html>

