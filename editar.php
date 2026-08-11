<?php
require("config.php");
if($_SERVER['REQUEST_METHOD'] === "GET")
    {
$id = $_GET["id"];
$row = $conexao->query("SELECT * FROM alunos WHERE id = $id")->fetch_assoc();}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>
<body>
    <h1>Editar Aluno</h1>
    <form method="post" action="atualizar.php">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        Nome: <input type="text" name="nome" value="<?= $row['nome']; ?>" required><br><br>
        Idade: <input type="number" name="idade" value="<?= $row['idade']; ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= $row['email']; ?>" required><br><br>
        <input type="submit" value="Atualizar">
    </form>
</body>
</html>