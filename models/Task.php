<?php
// ============================================================
// models/Task.php
// Camada de Modelo (M do MVC).
// Toda a lógica de acesso ao banco de dados fica aqui.
// O Controller chama os métodos desta classe — nunca acessa
// o banco diretamente.
// ============================================================

require_once __DIR__ . '/../config/database.php';

class Task {
    private PDO $pdo; // Propriedade tipada — boas práticas PHP 7.4+

    // O construtor recebe a conexão PDO (injeção de dependência)
    public function __construct() {
        $this->pdo = getConnection();
    }

    /**
     * Retorna todas as tarefas com suporte a filtro, busca e ordenação.
     *
     * @param string $status   'all' | 'pending' | 'done'
     * @param string $search   Termo de busca pelo título
     * @param string $order    'asc' | 'desc'
     * @return array
     */
    public function getAll(string $status = 'all', string $search = '', string $order = 'desc'): array {
        // Construímos a query dinamicamente e de forma segura
        $sql = "SELECT * FROM tasks WHERE 1=1"; // 1=1 facilita adicionar AND's
        $params = [];

        // Filtra por status se não for 'all'
        if ($status !== 'all') {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        // Busca por título (LIKE com % para busca parcial)
        if (!empty($search)) {
            $sql .= " AND title LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        // Valida direção da ordenação para evitar SQL Injection
        $order = strtolower($order) === 'asc' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY created_at $order";

        // Prepared statement: separa código SQL dos dados (previne SQL Injection)
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Busca uma tarefa pelo ID.
     */
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Cria uma nova tarefa.
     *
     * @return int ID da tarefa criada (lastInsertId)
     */
    public function create(string $title, string $description = ''): int {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tasks (title, description) VALUES (:title, :description)"
        );
        $stmt->execute([
            ':title'       => $title,
            ':description' => $description,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Atualiza título e descrição de uma tarefa existente.
     */
    public function update(int $id, string $title, string $description): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE tasks SET title = :title, description = :description WHERE id = :id"
        );
        return $stmt->execute([
            ':title'       => $title,
            ':description' => $description,
            ':id'          => $id,
        ]);
    }

    /**
     * Alterna o status da tarefa entre 'pending' e 'done'.
     */
    public function toggleStatus(int $id): array|false {
        // Busca o status atual primeiro
        $task = $this->getById($id);
        if (!$task) return false;

        $newStatus = $task['status'] === 'pending' ? 'done' : 'pending';

        $stmt = $this->pdo->prepare(
            "UPDATE tasks SET status = :status WHERE id = :id"
        );
        $stmt->execute([':status' => $newStatus, ':id' => $id]);

        // Retorna os dados atualizados da tarefa
        return $this->getById($id);
    }

    /**
     * Remove uma tarefa pelo ID.
     */
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Conta tarefas por status.
     * Retorna ['total' => X, 'pending' => Y, 'done' => Z]
     */
    public function getCounts(): array {
        $stmt = $this->pdo->query(
            "SELECT
                COUNT(*) as total,
                SUM(status = 'pending') as pending,
                SUM(status = 'done') as done
             FROM tasks"
        );
        return $stmt->fetch() ?: ['total' => 0, 'pending' => 0, 'done' => 0];
    }
}
