<?php 
session_start();
// session_close();
session_destroy();
header('Location:encuesta.php');
exit();

?>