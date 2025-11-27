<?php include "conexao.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - TaskMaster</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>TaskMaster - Login</h2>

    <form action="logar.php" method="POST">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <button type="submit">Entrar</button>
    </form>
</div>

</body>
</html>
