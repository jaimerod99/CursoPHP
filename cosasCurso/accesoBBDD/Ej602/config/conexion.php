<?php

//require_once './config.php';
require_once __DIR__ . '/config.php';
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of conexionPhp
 *
 * @author jaime.rodcas.3
 */
//require_once 'config.php';

class conexion extends mysqli {

    private $host = DB_HOST;
    private $database = DB_NAME;
    private $user = DB_USER;
    private $pass = DB_PASS;

    public function __construct() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        parent::__construct($this->host, $this->user, $this->pass, $this->database);
        if (mysqli_connect_errno()) {
            throw new exception(mysqli_connect_error(), mysqli_connect_errno());
        }
    }
}
