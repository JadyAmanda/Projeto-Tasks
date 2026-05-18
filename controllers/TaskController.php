<?php
// ============================================================
// controllers/TaskController.php
// Camada de Controle (C do MVC).
// Recebe as requisições, valida os dados e chama o Model.
// Nunca acessa o banco diretamente — delega ao Task model.
// ============================================================

require_once __DIR__ . '/../models/Task.php';

class TaskController {
    private Task $task; // Instância do Model

    public function __construct() {
        $this->task = new Task();
    }

    /**
     * Lista tarefas com filtros vindos da query string ($_GET).
     * Chamado pela view principal (index.php).
     */
    public function index(): array {
        $status = $_GET['status'] ?? 'all';
        $search = trim($_GET['search'] ?? '');
        $order  = $_GET['order']  ?? 'desc';

        // Valida o status para não passar valor inválido ao Model
        if (!in_array($status, ['all', 'pending', 'done'])) {
            $status = 'all';
        }

        return [
            'tasks'  => $this->task->getAll($status, $search, $order),
            'counts' => $this->task->getCounts(),
            'filter' => compact('status', 'search', 'order'), // array com as variáveis atuais
        ];
    }

    /**
     * Cria uma nova tarefa a partir de dados POST.
     * Retorna array para resposta JSON (usado pela API).
     */
    public function create(array $data): array {
        $title       = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');

        // Validação mínima
        if (empty($title)) {
            return ['success' => false, 'message' => 'O título é obrigatório.'];
        }

        if (strlen($title) > 255) {
            return ['success' => false, 'message' => 'Título muito longo (máx. 255 caracteres).'];
        }

        $id   = $this->task->create($title, $description);
        $task = $this->task->getById($id);

        return [
            'success' => true,
            'message' => 'Tarefa criada com sucesso!',
            'task'    => $task,
            'counts'  => $this->task->getCounts(),
        ];
    }

    /**
     * Atualiza uma tarefa existente.
     */
    public function update(int $id, array $data): array {
        $title       = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');

        if (empty($title)) {
            return ['success' => false, 'message' => 'O título é obrigatório.'];
        }

        if (!$this->task->getById($id)) {
            return ['success' => false, 'message' => 'Tarefa não encontrada.'];
        }

        $this->task->update($id, $title, $description);
        $task = $this->task->getById($id);

        return [
            'success' => true,
            'message' => 'Tarefa atualizada!',
            'task'    => $task,
            'counts'  => $this->task->getCounts(),
        ];
    }

    /**
     * Alterna o status (concluída/pendente) de uma tarefa.
     */
    public function toggleStatus(int $id): array {
        $task = $this->task->toggleStatus($id);

        if (!$task) {
            return ['success' => false, 'message' => 'Tarefa não encontrada.'];
        }

        $label = $task['status'] === 'done' ? 'concluída' : 'reaberta';

        return [
            'success' => true,
            'message' => "Tarefa $label!",
            'task'    => $task,
            'counts'  => $this->task->getCounts(),
        ];
    }

    /**
     * Remove uma tarefa.
     */
    public function delete(int $id): array {
        if (!$this->task->getById($id)) {
            return ['success' => false, 'message' => 'Tarefa não encontrada.'];
        }

        $this->task->delete($id);

        return [
            'success' => true,
            'message' => 'Tarefa removida.',
            'counts'  => $this->task->getCounts(),
        ];
    }
}
