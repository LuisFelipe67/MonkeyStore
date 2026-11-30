<?php
// Inicia a sessão (se ainda não foi iniciada) para mostrar as mensagens de erro/sucesso
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erro = $_SESSION['erro'] ?? '';
unset($_SESSION['erro']);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Criar Conta | Monkey Store</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="cadastro.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="conta-pagina">

        <div class="conta-card">

            <div class="conta-titulo">
                <h1 class="conta-titulo__nome">Criar minha conta</h1>
                <p class="conta-titulo__subtitulo">Informe os seus dados abaixo para criar sua conta.</p>
            </div>

            <?php if ($erro): ?>
                <p class="conta-msg-erro"><?= htmlspecialchars($erro) ?></p>
            <?php endif; ?>

            <form class="conta-form" action="cadastro_processa.php" method="POST">

                <div class="conta-campos-duplos">

                    <input class="conta-input" type="text" name="nome" placeholder="Nome" required>

                    <input class="conta-input" type="text" name="sobrenome" placeholder="Sobrenome" required>

                    <input class="conta-input" type="text" name="cpf" placeholder="CPF *" required>

                    <input class="conta-input" type="text" name="rg" placeholder="RG">

                </div>

                <div class="conta-campo-completo">

                    <input class="conta-input" type="email" name="email" placeholder="E-mail *" required>

                    <input class="conta-input" type="password" name="senha" placeholder="Senha *" minlength="8" required>

                </div>

                <div class="conta-salvar-senha">
                    <input class="conta-salvar-senha__input" type="checkbox" id="conta-salvar-senha">
                    <label class="conta-salvar-senha__rotulo" for="conta-salvar-senha">Salvar senha</label>
                </div>

                <button type="submit" class="conta-botao">
                    CRIAR CONTA
                </button>

            </form>

            <a href="Login.php" class="conta-voltar">
                Voltar para o login
            </a>

        </div>

    </main>

</body>
</html>