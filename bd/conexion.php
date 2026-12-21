<?php
try{
    $llave=mysqli_connect('127.0.0.1', 'pacofer', 'secret0', 'asir2', 3306);
}catch(mysqli_sql_exception $ex){
    die("Error en la conexion: ".$ex);
}