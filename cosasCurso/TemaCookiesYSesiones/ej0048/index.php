<?php
if($_SERVER["REQUEST_METHOD"]==="POST"){
    if(isset($_COOKIE['idioma']) && empty($_POST)){
        $result=match (true) {
             $_COOKIE['idioma']==="ES"=>"<h1>ES - Bienvenido</h1>" ,
             $_COOKIE['idioma']==="EN"=>"<h1>EN - Welcome</h1>" ,
             $_COOKIE['idioma']==="IT"=>"<h1>IT - Benvenuto</h1>" ,
             $_COOKIE['idioma']==="FR"=>"<h1>FR – Bienvenue</h1>" ,
           
        };
        echo $result;
    }else{
        // unset($_COOKIE['idioma']);
        $idioma=$_POST["idioma"];
        setcookie('idioma',$idioma,time()+3600);
         $result=match (true) {
             $_COOKIE['idioma']==="ES"=>"<h1>ES - Bienvenido</h1>",
             $_COOKIE['idioma']==="EN"=>"<h1>EN - Welcome</h1>" ,
             $_COOKIE['idioma']==="IT"=>"<h1>IT - Benvenuto</h1>" ,
             $_COOKIE['idioma']==="FR"=>"<h1>FR – Bienvenue</h1>" ,
             $_COOKIE['idioma']===""=>"<h1>Sin idioma</h1>" ,

           
        };
        echo $result;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio Idiomas Jaime Cookies</title>
</head>
<body>
    <form action="" method="POST">
        <select name="idioma" id="">
            <option value="ES" <?php echo( $_COOKIE['idioma']==="ES")?"selected":""; ?>>Español</option>
            <option value="EN" <?php echo( $_COOKIE['idioma']==="EN")?"selected":""; ?>>Ingles</option>
            <option value="IT" <?php echo( $_COOKIE['idioma']==="IT")?"selected":""; ?>>Italiano</option>
            <option value="FR" <?php echo( $_COOKIE['idioma']==="FR")?"selected":""; ?>>Francés</option>
        </select>
        <button type="submit">Enviar </button>
    </form>
</body>
</html>