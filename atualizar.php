<?php
require("config.php");
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = $_POST["id"];
    $nome = $_POST["nome"];
    $idade = $_POST["idade"];
    $email = $_POST["email"];

    $sql = "UPDATE alunos SET nome=?, idade=?, email=? WHERE id=?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sisi", $nome, $idade, $email, $id);
    $stmt->execute();

    header("Location: index.php");
}

?>