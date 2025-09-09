<?php
session_start(); // Inicia a sessão para poder usar variáveis de sessão
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-T">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-container { background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="login-container">
       <h2>Login</h2>
        <?php
        // Se houver uma mensagem de erro na URL, exibe-a
        if (isset($_GET['erro'])) {
            echo '<p class="error">Email ou senha inválidos!</p>';
        }
        // Se houver uma mensagem de sucesso do cadastro, exibe-a
        if (isset($_GET['sucesso'])) {
            echo '<p class="success">' . htmlspecialchars($_GET['sucesso']) . '</p>';
        }
        ?>
        <form action="login.php" method="POST">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit">Entrar</button>
    </form>
    <a href="cadastro.php" class="cadastro-link">Não tem uma conta? Cadastre-se</a>

        </form>
    </div>
</body>
</html>