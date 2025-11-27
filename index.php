<?php
include "conexao.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$busca = isset($_GET['busca']) ? $_GET['busca'] : "";

$sql = "SELECT * FROM tarefas 
        WHERE titulo LIKE '%$busca%' 
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - TaskMaster</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h2>Tarefas</h2>
        <a class="logout" href="logout.php">Sair</a>
    </div>

    <form method="GET">
        <input type="text" name="busca" placeholder="Buscar por título..." value="<?php echo $busca; ?>">
        <button type="submit">Buscar</button>
    </form>

    <br>

    <a href="adicionar.php" class="btn-add">+ Adicionar Nova Tarefa</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Prioridade</th>
            <th>Data</th>
            <th>Ações</th>
        </tr>

        <?php while ($t = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= $t['titulo'] ?></td>
            <td><?= $t['prioridade'] ?></td>
            <td><?= $t['data_criacao'] ?></td>
            <td>
                <a class="btn-edit" href="editar.php?id=<?= $t['id'] ?>">Editar</a> |
                <a class="btn-delete"
                   onclick="return confirm('Deseja excluir esta tarefa?')"
                   href="excluir.php?id=<?= $t['id'] ?>">Excluir</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
