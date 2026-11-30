
<?php
$paginaAtual = basename($_SERVER['PHP_SELF']);

function ativo($pagina, $paginaAtual) {
    return $pagina === $paginaAtual ? 'ativo' : '';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Monkey Store</title>

    <!-- CONEXÃO COM O CSS -->
    <link rel="stylesheet" href="header.css">
</head>

<body>

<header class="header">
    <div class="header-container">

        <!-- LOGO -->
        <a href="index.php" class="logo">
            <img src="imagens/Logo.png" alt="Monkey Store">
            <span>Monkey <strong>Store</strong></span>
        </a>

        <!-- MENU -->
        <nav class="menu">
            <a href="index.php" class="<?= ativo('index.php', $paginaAtual) ?>">Início</a>
            <a href="produtos.php" class="<?= ativo('produtos.php', $paginaAtual) ?>">Produtos</a>
            <a href="categorias.php" class="<?= ativo('categorias.php', $paginaAtual) ?>">Categorias</a>
            <a href="ofertas.php" class="<?= ativo('ofertas.php', $paginaAtual) ?>">Ofertas</a>
            <a href="sobre.php" class="<?= ativo('sobre.php', $paginaAtual) ?>">Sobre nós</a>
            <a href="contato.php" class="<?= ativo('contato.php', $paginaAtual) ?>">Contato</a>
        </nav>

        <!-- PESQUISA E ÍCONES -->
        <div class="header-actions">

            <form action="produtos.php" method="GET" class="search-box">
                <input type="text" name="busca" placeholder="O que você está procurando?">

                <button type="submit" aria-label="Pesquisar">
                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m16 16 5 5"></path>
                    </svg>
                </button>
            </form>

            <!-- USUÁRIO -->
            <a href="login.php" class="header-icon" aria-label="Minha conta">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="5"></circle>
                    <path d="M3 21c0-5 4-8 9-8s9 3 9 8"></path>
                </svg>
            </a>

            <!-- CARRINHO -->
            <a href="carrinho.php" class="header-icon" aria-label="Carrinho">
                <svg viewBox="0 0 24 24">
                    <path d="M2 3h2l3 13h12l3-10H5"></path>
                    <circle cx="9" cy="21" r="1.5"></circle>
                    <circle cx="18" cy="21" r="1.5"></circle>
                </svg>
            </a>

            <!-- FAVORITOS -->
            <a href="Login.php" class="header-icon" aria-label="Favoritos">
                <svg viewBox="0 0 24 24">
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"></path>
                </svg>
            </a>

        </div>

    </div>
</header>

</body>
</html>
