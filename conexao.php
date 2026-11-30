<?php
/**
 * conexao.php - conexão com o banco MonkeyStore (PDO)
 *
 * Use em qualquer arquivo PHP:
 *   require_once __DIR__ . '/conexao.php';
 * Depois é só usar a variável $pdo.
 */

$db_host = 'localhost';
$db_nome = 'MonkeyStore';
$db_user = 'root';   // usuário do seu MySQL
$db_pass = 'monkey123';// senha do seu MySQL (no XAMPP costuma ser vazia)
$db_porta = 3306;    // porta do MySQL (confira no Workbench, em Connection > Port)

// Deixe true só enquanto estiver testando. Quando tudo funcionar, mude para false.
$modo_debug = true;

try {
    $pdo = new PDO(
        "mysql:host=$db_host;port=$db_porta;dbname=$db_nome;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Erro de conexão: ' . $e->getMessage());
    http_response_code(500);
    if ($modo_debug) {
        exit('Erro de conexão: ' . htmlspecialchars($e->getMessage()));
    }
    exit('Não foi possível conectar ao banco de dados.');
}