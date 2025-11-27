<?php
include "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    
    $user = mysqli_fetch_assoc($result);

    if (password_verify($senha, $user['senha'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nome'] = $user['nome'];

        header("Location: index.php");
        exit;

    }
}

echo "Login inválido!";
?>
