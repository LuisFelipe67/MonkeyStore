<?php
/**
 * cadastro_processa.php - recebe o formulário "Criar minha conta"
 *
 * No HTML do formulário:
 *   <form action="cadastro_processa.php" method="post">
 * Campos (atributo name): nome, sobrenome, cpf, rg, email, senha
 */

session_start();
require_once __DIR__ . '/conexao.php';

$pagina_cadastro = 'cadastro.php'; // ajuste para o nome da sua tela de cadastro
$pagina_login    = 'Login.php';    // ajuste para o nome da sua tela de login

function voltar_com_erro(string $msg, string $destino): void
{
    $_SESSION['erro'] = $msg;
    header("Location: $destino");
    exit;
}

function cpf_valido(string $cpf): bool
{
    if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }
    for ($t = 9; $t < 11; $t++) {
        $soma = 0;
        for ($i = 0; $i < $t; $i++) {
            $soma += $cpf[$i] * (($t + 1) - $i);
        }
        $digito = ((10 * $soma) % 11) % 10;
        if ($cpf[$t] != $digito) {
            return false;
        }
    }
    return true;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $pagina_cadastro");
    exit;
}

$nome      = trim($_POST['nome'] ?? '');
$sobrenome = trim($_POST['sobrenome'] ?? '');
$cpf       = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
$rg        = trim($_POST['rg'] ?? '');
$email     = strtolower(trim($_POST['email'] ?? ''));
$senha     = $_POST['senha'] ?? '';

// --- Validações ---
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    voltar_com_erro('Informe um e-mail válido.', $pagina_cadastro);
}
if (!cpf_valido($cpf)) {
    voltar_com_erro('Informe um CPF válido.', $pagina_cadastro);
}
if (strlen($senha) < 8) {
    voltar_com_erro('A senha precisa ter pelo menos 8 caracteres.', $pagina_cadastro);
}

// --- E-mail ou CPF já cadastrado? ---
$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? OR cpf = ? LIMIT 1');
$stmt->execute([$email, $cpf]);
if ($stmt->fetch()) {
    voltar_com_erro('Já existe uma conta com esse e-mail ou CPF.', $pagina_cadastro);
}

// --- Salva o usuário ---
$stmt = $pdo->prepare(
    'INSERT INTO usuarios (nome, sobrenome, cpf, rg, email, senha_hash)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $nome !== '' ? $nome : null,
    $sobrenome !== '' ? $sobrenome : null,
    $cpf,
    $rg !== '' ? $rg : null,
    $email,
    password_hash($senha, PASSWORD_DEFAULT),
]);

$_SESSION['sucesso'] = 'Conta criada com sucesso! Faça login para continuar.';
header("Location: $pagina_login");
exit;
