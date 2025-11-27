<?php
include "conexao.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM tarefas WHERE id=$id";
$r = mysqli_query($conn, $sql);
$t = mysqli_fetch_assoc($r);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $prioridade = $_POST['prioridade'];

    $sql_u = "UPDATE tarefas SET 
                titulo='$titulo',
                descricao='$descricao',
                prioridade='$prioridade'
              WHERE id=$id";

    mysqli_query($conn, $sql_u);

    header("Location: index.php?msg=editado");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Tarefa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Editar Tarefa</h2>

    <form method="POST">
        <label>Título:</label>
        <input type="text" name="titulo" value="<?= $t['titulo'] ?>" required>

        <label>Descrição:</label>
        <textarea name="descricao"><?= $t['descricao'] ?></textarea>

        <label>Prioridade:</label>
        <select name="prioridade">
            <option <?= $t['prioridade']=='Baixa'?'selected':'' ?>>Baixa</option>
            <option <?= $t['prioridade']=='Media'?'selected':'' ?>>Media</option>
            <option <?= $t['prioridade']=='Alta'?'selected':'' ?>>Alta</option>
        </select>

        <button type="submit">Salvar Alterações</button>
    </form>

</div>

</body>
</html>
