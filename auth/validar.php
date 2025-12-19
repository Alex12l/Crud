<?php
session_start();
include '../config/conexion.php';


$email = $_POST['email'];
$pass = md5($_POST['password']);


$sql = "SELECT * FROM usuarios WHERE email='$email' AND password='$pass'";
$res = $cn->query($sql);


if($fila = $res->fetch_assoc()){
$_SESSION['rol'] = $fila['rol'];
if($fila['rol']=='admin') header('Location: ../admin/productos.php');
else header('Location: ../usuario/vista.php');
}else{
echo 'Credenciales incorrectas';
}
?>