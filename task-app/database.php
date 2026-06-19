<?php 
$connection=mysqli_connect('localhost','root','root','tasks-app',13306);
if($connection){
    echo "Database is connected";
}
?>