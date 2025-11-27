<?php
include "conexao.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM tarefas WHERE id=$id";
mysqli_query($conn, $sql);

header("Location: index.php?msg=excluido");
exit;
?>
