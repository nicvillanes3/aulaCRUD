<?php
//Dados de conexão (configurção do XAMPP)
$hostname = "localhost"; //Servidor local 
$username = "root"; // Usuário padrão do MySQL no XAMPP
$password = ""; //Senha em branco no XAMPP
$database = "escola"; //Nome do banco que criamos

//Criando a conexão
$conexao = new mysqli($hostname, $username, $password, $database);

//Verificando se deu erro 
if ($conexao->connect_error){
    die ("Falha na conexão: " . $conexao->connect_error);
}

echo "Conectado com sucesso ao banco de dados";
?>