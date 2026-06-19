<?php
include_once 'config.php';
class Conexionmysqli extends mysqli {
  private $host = DB_HOST;
  private $database = DB_NAME;
  private $user =  DB_USER;
  private $pass =  DB_PASS;
 
   public function __construct() {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    parent::__construct($this->host, $this->user, $this->pass, $this->database);
    // comprobar que se ha establecido bien la conexion
    if( mysqli_connect_errno() ) {
      throw new exception(mysqli_connect_error(), mysqli_connect_errno()); 
    }
    else {
      //echo "ok conexion";
    }
  } 
         
}
?>