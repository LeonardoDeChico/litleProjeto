<?php
// 1. Incluir o arquivo de conexão
require_once 'conexao.php';

// 2. Verificar se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Obter e limpar os dados do formulário
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha = $_POST['senha'];

    // 4. Validar os dados (exemplo simples)
    if (empty($nome) || empty($email) || empty($senha)) {
        header("Location: cadastro.php?erro=Todos os campos são obrigatórios!");
        exit();
    }

    // 5. Verificar se o email já existe no banco
    $sql_verifica_email = "SELECT id FROM usuarios WHERE email = ?";
    $stmt_verifica = mysqli_prepare($conexao, $sql_verifica_email);
    mysqli_stmt_bind_param($stmt_verifica, "s", $email);
    mysqli_stmt_execute($stmt_verifica);
    mysqli_stmt_store_result($stmt_verifica);

    if (mysqli_stmt_num_rows($stmt_verifica) > 0) {
        // Email já cadastrado
        header("Location: cadastro.php?erro=Este email já está em uso!");
        exit();
    }
    
    mysqli_stmt_close($stmt_verifica);


    // 6. Criptografar a senha (MUITO IMPORTANTE)
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // 7. Preparar a consulta SQL para inserir o novo usuário
    $sql_inserir = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
    
    $stmt_inserir = mysqli_prepare($conexao, $sql_inserir);

    if ($stmt_inserir) {
        // Vincular os parâmetros
        mysqli_stmt_bind_param($stmt_inserir, "sss", $nome, $email, $senha_hash);

        // 8. Executar a consulta e verificar o resultado
        if (mysqli_stmt_execute($stmt_inserir)) {
            // Sucesso! Redirecionar para a página de login com uma mensagem
            header("Location: index.php?sucesso=Cadastro realizado com sucesso! Faça o login.");
            exit();
        } else {
            // Falha ao inserir
            header("Location: cadastro.php?erro=Ocorreu um erro ao cadastrar. Tente novamente.");
            exit();
        }

        mysqli_stmt_close($stmt_inserir);
    } else {
        echo "Erro ao preparar a consulta de inserção.";
    }

    // Fechar a conexão
    mysqli_close($conexao);

} else {
    // Se o acesso não for via POST, redireciona para a página de cadastro
    header("Location: cadastro.php");
    exit();
}
?>