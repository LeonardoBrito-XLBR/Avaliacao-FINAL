<?php
include "conexao.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $prioridade = $_POST['prioridade'];

    $sql = "INSERT INTO tarefas (titulo, descricao, prioridade)
            VALUES ('$titulo', '$descricao', '$prioridade')";

    mysqli_query($conn, $sql);

    header("Location: index.php?msg=adicionado");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Adicionar Tarefa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Adicionar Nova Tarefa</h2>

    <form method="POST">
        <label>Título:</label>
        <input type="text" name="titulo" required>

        <label>Descrição:</label>
        <textarea name="descricao"></textarea>

        <label>Prioridade:</label>
        <select name="prioridade">
            <option>Baixa</option>
            <option>Media</option>
            <option>Alta</option>
        </select>

        <button type="submit">Salvar</button>
    </form>

</div>

</body>
</html>
