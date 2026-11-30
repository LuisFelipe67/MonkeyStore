<?php
// Inicia a sessão (se ainda não foi iniciada) para mostrar as mensagens de erro/sucesso
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erro    = $_SESSION['erro'] ?? '';
$sucesso = $_SESSION['sucesso'] ?? '';
unset($_SESSION['erro'], $_SESSION['sucesso']);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Monkey Store</title>

     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="Login.css">
</head>

<body>
        <?php include 'header.php'; ?>

    <main class="login-container">

        <!-- CARD DE LOGIN -->
        <section class="login-card">

            <div class="login-titulo">
                <h1>Acesse sua conta</h1>
                <p>Informe seus dados para continuar</p>
            </div>

            <?php if ($sucesso): ?>
                <p class="msg-sucesso"><?= htmlspecialchars($sucesso) ?></p>
            <?php endif; ?>

            <?php if ($erro): ?>
                <p class="msg-erro"><?= htmlspecialchars($erro) ?></p>
            <?php endif; ?>

            <form action="login_processa.php" method="POST">

                <div class="campos-login">

                    <input
                        type="email"
                        name="email"
                        placeholder="E-mail *"
                        required
                    >

                    <input
                        type="password"
                        name="senha"
                        placeholder="Senha *"
                        required
                    >

                </div>

                <div class="lembrar-dados">
                    <input type="checkbox" id="lembrar">
                    <label for="lembrar">Lembrar meus dados</label>
                </div>

                <button type="submit" class="btn-acessar">
                    ACESSAR CONTA
                </button>

                <a href="RecuperarSenha.html" class="esqueci-senha">
                    Esqueci minha senha
                </a>

                <!-- DIVISOR -->
                <div class="divisor">
                    <span></span>
                    <p>ou</p>
                    <span></span>
                </div>

                <!-- GOOGLE -->
                <button type="button" class="btn-social">

                    <svg class="google-icon" viewBox="0 0 48 48">
                        <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3A12 12 0 1 1 24 12c3.1 0 5.9 1.2 8 3.1l5.7-5.7A20 20 0 1 0 44 24c0-1.2-.1-2.4-.4-3.5z"/>
                        <path fill="#FF3D00" d="m6.3 14.7 6.6 4.8A12 12 0 0 1 24 12c3.1 0 5.9 1.2 8 3.1l5.7-5.7A20 20 0 0 0 6.3 14.7z"/>
                        <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.3l-6.2-5.2A12 12 0 0 1 12.8 29l-6.5 5A20 20 0 0 0 24 44z"/>
                        <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3a12 12 0 0 1-4.1 5.5l6.2 5.2A20 20 0 0 0 44 24c0-1.2-.1-2.4-.4-3.5z"/>
                    </svg>

                    ACESSAR COM O GOOGLE

                </button>

                <!-- GITHUB -->
                <button type="button" class="btn-social">

                    <svg class="github-icon" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M12 .9a11.1 11.1 0 0 0-3.5 21.6c.6.1.8-.3.8-.6v-2.1c-3.4.7-4.1-1.4-4.1-1.4-.5-1.4-1.3-1.7-1.3-1.7-1.1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1.1 1.8 2.7 1.3 3.4 1 .1-.8.4-1.3.7-1.6-2.7-.3-5.5-1.4-5.5-6.1 0-1.3.5-2.4 1.2-3.2-.1-.3-.5-1.6.1-3.2 0 0 1-.3 3.3 1.2a11.4 11.4 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.6 1.6.2 2.9.1 3.2.8.8 1.2 1.9 1.2 3.2 0 4.7-2.8 5.8-5.5 6.1.4.3.7 1 .7 2v3c0 .3.2.7.8.6A11.1 11.1 0 0 0 12 .9z"/>
                    </svg>

                    ACESSAR COM O GITHUB

                </button>

            </form>

        </section>

        <!-- CARD DE CADASTRO -->
        <section class="cadastro-card">

            <div class="cadastro-conteudo">

                <!-- ÍCONE DE USUÁRIO -->
                <svg class="usuario-icon" viewBox="0 0 48 48">
                    <circle cx="20" cy="14" r="9"></circle>
                    <path d="M4 39c0-9 7-16 16-16 4 0 7 1 10 4"></path>
                    <path d="M38 29v14"></path>
                    <path d="M31 36h14"></path>
                </svg>

                <h2>Novo por aqui?</h2>

                <p>
                    Crie sua conta e aproveite todos os
                    benefícios de ser um cliente Monkey Store.
                </p>

                <a href="cadastro.php" class="btn-criar">
                    CRIAR CONTA
                </a>

            </div>

        </section>

    </main>

</body>
</html>