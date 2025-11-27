<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "db_taskmaster";

$conn = mysqli_connect($server, $user, $pass, $db);

if (!$conn) {
    echo("Erro ao conectar: " . mysqli_connect_error());
}
?>
