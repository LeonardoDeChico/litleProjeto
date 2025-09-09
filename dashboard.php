<?php
// Inicia a sessão
session_start();

// Verifica se o usuário NÃO está logado
// Se não existir a variável de sessão usuario_id,
// significa que ele não fez o login e será redirecionado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php"); // Redireciona para a página de login
    exit(); // Garante que o script pare de ser executado
}

// Se o usuário estiver logado, podemos exibir o conteúdo da página
$nome_usuario = $_SESSION['usuario_nome'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Usuário</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .dashboard { max-width: 800px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        .logout-link { display: inline-block; margin-top: 20px; color: red; }
    </style>
</head>
<body>

    <div class="dashboard">
        <h1>Bem-vindo ao seu Painel, <?php echo htmlspecialchars($nome_usuario); ?>!</h1>
        <p>Este é um conteúdo exclusivo para usuários logados.</p>
        
        <a href="logout.php" class="logout-link">Sair (Logout)</a>
    </div>

</body>
</html>