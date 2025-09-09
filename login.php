<?php
// 1. Iniciar a sessão
session_start();

// 2. Incluir o arquivo de conexão
require_once 'conexao.php';

// 3. Verificar se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 4. Limpar e obter os dados do formulário
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha_digitada = $_POST['senha'];

    // 5. Preparar a consulta SQL para evitar SQL Injection
    $sql = "SELECT id, nome, senha FROM usuarios WHERE email = ?";
    
    // Preparar a declaração
    $stmt = mysqli_prepare($conexao, $sql);
    
    if ($stmt) {
        // Vincular o parâmetro de email
        mysqli_stmt_bind_param($stmt, "s", $email);

        // Executar a consulta
        mysqli_stmt_execute($stmt);

        // Obter o resultado
        $resultado = mysqli_stmt_get_result($stmt);

        // 6. Verificar se o usuário foi encontrado
        if (mysqli_num_rows($resultado) == 1) {
            $usuario = mysqli_fetch_assoc($resultado);
            $senha_hash_bd = $usuario['senha'];

            // 7. Verificar se a senha digitada corresponde à senha no banco
            if (password_verify($senha_digitada, $senha_hash_bd)) {
                // Senha correta!
                // 8. Armazenar dados do usuário na sessão
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                
                // Redirecionar para a página do painel
                header("Location: dashboard.php");
                exit();
            } else {
                // Senha incorreta
                header("Location: index.php?erro=1");
                exit();
            }
        } else {
            // Usuário (email) não encontrado
            header("Location: index.php?erro=1");
            exit();
        }
        
        // Fechar a declaração
        mysqli_stmt_close($stmt);
    } else {
        echo "Erro ao preparar a consulta.";
    }

    // Fechar a conexão
    mysqli_close($conexao);
} else {
    // Se não for POST, redireciona para a página de login
    header("Location: index.php");
    exit();
}
?>