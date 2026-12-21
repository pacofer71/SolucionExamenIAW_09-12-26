<?php
$id=filter_input(INPUT_POST, 'id_amenaza', FILTER_VALIDATE_INT);
if(!$id){
    header('Location:index.php');
    exit;
}
session_start();
require __DIR__."/../bd/conexion.php";
$q="delete from amenazas where id=?";
$stmt=mysqli_prepare($llave, $q);
if($stmt){
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($llave);
    $_SESSION['mensaje']="Amenaza eliminada.";
    header('Location:index.php');
    exit;

}