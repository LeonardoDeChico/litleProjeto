<?php
// Configurações do banco de dados
$servidor = "localhost";
$usuario = "root";
$senha_db = ""; // Por padrão, a senha do root no XAMPP é vazia
$banco = "test";

// Criar a conexão
$conexao = mysqli_connect($servidor, $usuario, $senha_db, $banco);

// Checar a conexão
if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}

// Opcional: Definir o charset para UTF-8 para evitar problemas com acentos
mysqli_set_charset($conexao, "utf8");
?>