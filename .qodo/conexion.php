<?php

$_SERVER = "localhost";
$user = "root";
$pass = "";
$db = "19barberia";

$conexion = new mysqli($_SERVER,$user,$pass,$db);
if ($conexion->conect_errno) {
    die("conexion fallida" . $conexion->connect_errno );
} else {
    echo"conectado";
}