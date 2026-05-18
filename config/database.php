<?php
// ============================================================
// config/database.php
// Responsável pela conexão com o banco de dados via PDO.
// PDO = PHP Data Objects — interface segura para acesso a BD.
// ============================================================

define('DB_HOST', 'localhost');   // Endereço do servidor MySQL
define('DB_NAME', 'todo_app');    // Nome do banco de dados
define('DB_USER', 'root');        // Usuário do MySQL
define('DB_PASS', '');            // Senha do MySQL (vazia no XAMPP padrão)
define('DB_CHARSET', 'utf8mb4'); // Charset para suportar emojis e acentos

/**
 * Cria e retorna uma conexão PDO com o banco de dados.
 * Usamos uma função para que possamos reutilizar em qualquer arquivo.
 */
function getConnection(): PDO {
    // DSN = Data Source Name — string de configuração do PDO
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Lança exceções em erros
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Retorna arrays associativos
        PDO::ATTR_EMULATE_PREPARES   => false,                   // Usa prepared statements reais
    ];

    try {
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Em produção, nunca exiba detalhes do erro ao usuário
        http_response_code(500);
        die(json_encode(['error' => 'Erro de conexão com o banco de dados.']));
    }
}
