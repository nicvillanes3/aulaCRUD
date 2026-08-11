<?php
include("config.php");
$result = $conexao->query("SELECT * FROM alunos ORDER BY id DESC");

echo "<table>";
echo "<tr><th>ID</th><th>Nome</th><th>Idade</th><th>Email</th><th>Ações</th><tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['nome'] . "</td>";
    echo "<td>" . $row['idade'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>
        <a href='editar.php?id=".$row['id']."'>Editar</a> |
        <a href='excluir.php?id=".$row['id']."'>Excluir</a>
        </td>";
    echo "</tr>";
}
echo "</table>";
?>