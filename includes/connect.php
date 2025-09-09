<?php 
$con = new mysqli('localhost','root','','ecommerce_db'); // usa el nombre real de tu DB
if ($con->connect_error) {
    die("Conexión fallida: " . $con->connect_error);
}
?>
