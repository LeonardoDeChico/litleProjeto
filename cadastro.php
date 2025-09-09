<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Cadastro</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .cadastro-container { background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); width: 300px; }
        h2 { text-align: center; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .message { text-align: center; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        .login-link { display: block; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="cadastro-container">
        <h2>Criar Conta</h2>

        <?php
        // Exibe mensagens de sucesso ou erro que vêm da URL
        if (isset($_GET['erro'])) {
            echo '<p class="message error">' . htmlspecialchars($_GET['erro']) . '</p>';
        }
        if (isset($_GET['sucesso'])) {
            echo '<p class="message success">' . htmlspecialchars($_GET['sucesso']) . '</p>';
        }
        ?>

        <form action="registrar.php" method="POST">
            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Cadastrar</button>
        </form>
        <a href="index.php" class="login-link">Já tem uma conta? Faça login</a>
    </div>
</body>
</html>