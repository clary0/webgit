<?php

session_start();
include("conexion.php");

$usuario = $_POST['usuario'];
$password = hash("sha256", $_POST['password']);

$sql = "SELECT * FROM usuarios
WHERE usuario='$usuario'
AND password='$password'";

$resultado = $conexion->query($sql);

if($resultado && $resultado->num_rows>0){

    $_SESSION["usuario"]=$usuario;

    header("Location: inicio.php");
    exit;

}else{

    // Redirigir al login mostrando alerta de error
    header("Location: login.php?error=1");
    exit;

}

?>