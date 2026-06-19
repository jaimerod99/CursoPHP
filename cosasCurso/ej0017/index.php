<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrab básico recorrido</title>
</head>
<body>
    <?php 
    $nombres=array("Jaime","Maria","Miguel","Daniel","Laura");
    foreach($nombres as $nombre){
        echo "<h5>Conozco a alguien llamado ".$nombre."</h5>";
    };
    for($i=0;$i<count($nombres);$i++){
         echo "<h5>Conozco a alguien llamado ".$nombres[$i]."</h5>";

    };
    ?>
</body>
</html>