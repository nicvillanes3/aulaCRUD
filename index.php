<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    <h1>CRUD Aluno - Aula 1 </h1>
    <h2>Cadastrar Aluno</h2>
    <form method= "POST" action= "cadastrar.php">
        Nome: <input type= "text" name="nome" required><br><br>
        Idade: <input type= "number" name="idade" required><br><br>
        Email: <input type= "email" name= "email"><br><br>
        <input type="submit" value="Cadastrar">
</form>

<hr>
<h2>Lista de Alunos</h2>
<?php include("listar.php"); ?>
</body>
</html>