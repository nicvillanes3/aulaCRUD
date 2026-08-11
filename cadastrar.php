<?php
require("config.php");
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $email = $_POST['email'];

    $sql = "INSERT INTO alunos (nome, idade, email) VALUES (?,?,?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sis", $nome, $idade, $email); //parâmetro escondido, evitar invasões
    $stmt->execute();

    header("Location: index.php");
}
?>