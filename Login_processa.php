<?php
/**
 * login_processa.php - recebe o formulário "Acesse sua conta"
 *
 * No HTML do formulário:
 *   <form action="login_processa.php" method="post">
 * Campos (atributo name): email, senha
 */

session_start();
require_once __DIR__ . '/conexao.php';

$pagina_login = 'Login.php'; // ajuste para o nome da sua tela de login
$pagina_inicial = 'index.php'; // para onde ir depois de logar

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $pagina_login");
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$senha = $_POST['senha'] ?? '';

$stmt = $pdo->prepare('SELECT id, nome, senha_hash, ativo FROM usuarios WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$usuario = $stmt->fetch();

// Mensagem genérica de propósito: não revela se o e-mail existe
if (
    !$usuario
    || !$usuario['ativo']
    || $usuario['senha_hash'] === null
    || !password_verify($senha, $usuario['senha_hash'])
) {
    $_SESSION['erro'] = 'E-mail ou senha incorretos.';
    header("Location: $pagina_login");
    exit;
}

// Login ok
session_regenerate_id(true);
$_SESSION['usuario_id']   = $usuario['id'];
$_SESSION['usuario_nome'] = $usuario['nome'];

$pdo->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
    ->execute([$usuario['id']]);

header("Location: $pagina_inicial");
exit;