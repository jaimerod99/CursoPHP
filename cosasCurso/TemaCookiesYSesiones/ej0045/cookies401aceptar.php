<?php
/**
 * Cookies 301
*/ 
    if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        //crear cookie
        $caducidad = time() + (60 * 60 * 24 * 365);
	      setcookie('politica', '1', $caducidad);
        echo '<p>Cookie creada</p>';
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
    
            <p>Cookie creada</p>
             <p>Bienvenido a mi web</p>
			      <p>Puede ver los contenidos</p>
            <form method="POST" action="cookies401borrar.php">
           <button  type="submit" name="borrar">Borrar cookies</button>
          </form>
            
        
     
</body>
</html>

