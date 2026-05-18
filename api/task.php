<?php
// ============================================================
// api/task.php
// Endpoint AJAX — recebe requisições fetch() do JavaScript
// e retorna respostas em JSON.
// Não tem HTML. É pura comunicação de dados.
// ============================================================

// Permite que a página acesse a API (CORS — útil em dev)
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Preflight OPTIONS (navegador verifica permissões antes de enviar dados)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Inclui o Controller (que já inclui o Model e a conexão)
require_once __DIR__ . '/../controllers/TaskController.php';

$controller = new TaskController();

// Lê o método HTTP da requisição (GET, POST, PUT, DELETE)
$method = $_SERVER['REQUEST_METHOD'];

// Lê o ID da query string, se existir (?id=5)
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Para PUT e DELETE, o PHP não popula $_POST automaticamente.
// Precisamos ler o corpo da requisição manualmente.
$body = [];
$rawInput = file_get_contents('php://input');
if (!empty($rawInput)) {
    $body = json_decode($rawInput, true) ?? [];
}

// Para POST com FormData, $_POST já estará populado.
// Mesclamos para suportar ambos os formatos.
$data = array_merge($body, $_POST);

// ── Roteamento ────────────────────────────────────────────────
// Mapeamos Método HTTP + parâmetros para ações do Controller.

$response = match(true) {

    // POST /api/task.php  → Criar tarefa
    $method === 'POST' && empty($id) => $controller->create($data),

    // PUT /api/task.php?id=5&action=toggle → Alternar status
    $method === 'PUT' && $id > 0 && ($_GET['action'] ?? '') === 'toggle'
        => $controller->toggleStatus($id),

    // PUT /api/task.php?id=5 → Editar tarefa
    $method === 'PUT' && $id > 0 => $controller->update($id, $data),

    // DELETE /api/task.php?id=5 → Remover tarefa
    $method === 'DELETE' && $id > 0 => $controller->delete($id),

    // Fallback: método/rota não reconhecida
    default => ['success' => false, 'message' => 'Rota não encontrada.'],
};

// Define o código HTTP com base no sucesso da operação
http_response_code($response['success'] ? 200 : 400);

// Converte o array PHP para JSON e envia
echo json_encode($response, JSON_UNESCAPED_UNICODE);
