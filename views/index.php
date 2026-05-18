<?php
// ============================================================
// views/index.php
// View principal — exibe o formulário e a lista de tarefas.
// Recebe $tasks, $counts e $filter do Controller via index.php
// ============================================================

// Garante que as variáveis existem mesmo se chamado diretamente
$tasks  = $tasks  ?? [];
$counts = $counts ?? ['total' => 0, 'pending' => 0, 'done' => 0];
$filter = $filter ?? ['status' => 'all', 'search' => '', 'order' => 'desc'];

// Inclui o cabeçalho (que abre <html>, <head> e <body>)
require_once __DIR__ . '/components/header.php';
?>

<main class="app-main">
    <div class="container">

        <!-- ── Formulário de Nova Tarefa ─────────────────── -->
        <div class="card-pastel mb-4">
            <h2 class="section-title">
                <i class="bi bi-plus-circle-fill me-2"></i>Nova Tarefa
            </h2>

            <div class="row g-3">
                <div class="col-md-5">
                    <input
                        type="text"
                        id="new-title"
                        class="form-control pastel-input"
                        placeholder="O que você precisa fazer? ✨"
                        maxlength="255"
                    >
                </div>
                <div class="col-md-5">
                    <input
                        type="text"
                        id="new-description"
                        class="form-control pastel-input"
                        placeholder="Descrição (opcional)"
                    >
                </div>
                <div class="col-md-2">
                    <button id="btn-add" class="btn btn-pastel-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i> Adicionar
                    </button>
                </div>
            </div>
        </div>

        <!-- ── Filtros e Busca ────────────────────────────── -->
        <div class="card-pastel mb-4">
            <div class="row g-3 align-items-center">

                <!-- Busca por nome -->
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input
                            type="text"
                            id="search-input"
                            class="form-control pastel-input border-start-0"
                            placeholder="Buscar tarefas..."
                            value="<?= htmlspecialchars($filter['search']) ?>"
                        >
                    </div>
                </div>

                <!-- Filtro por status -->
                <div class="col-md-4">
                    <div class="btn-group w-100 filter-group" role="group">
                        <?php
                        // Gera os botões de filtro dinamicamente
                        $filters = [
                            'all'     => '🗂️ Todas',
                            'pending' => '⏳ Pendentes',
                            'done'    => '✅ Concluídas',
                        ];
                        foreach ($filters as $value => $label):
                            $active = $filter['status'] === $value ? 'active' : '';
                        ?>
                            <button
                                type="button"
                                class="btn btn-filter <?= $active ?>"
                                data-filter="<?= $value ?>"
                            >
                                <?= $label ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Ordenação por data -->
                <div class="col-md-4">
                    <select id="order-select" class="form-select pastel-input">
                        <option value="desc" <?= $filter['order'] === 'desc' ? 'selected' : '' ?>>
                            📅 Mais recentes primeiro
                        </option>
                        <option value="asc" <?= $filter['order'] === 'asc' ? 'selected' : '' ?>>
                            📅 Mais antigas primeiro
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <!-- ── Lista de Tarefas ───────────────────────────── -->
        <div id="tasks-list">
            <?php if (empty($tasks)): ?>
                <!-- Estado vazio -->
                <div class="empty-state">
                    <div class="empty-icon">🌸</div>
                    <p>Nenhuma tarefa encontrada.</p>
                    <small>Crie sua primeira tarefa acima!</small>
                </div>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <?php
                    /*
                     * htmlspecialchars() — escapa caracteres especiais (< > & " ')
                     * Previne XSS (Cross-Site Scripting): impede que código malicioso
                     * inserido no banco seja executado como HTML.
                     */
                    $isDone = $task['status'] === 'done';
                    ?>
                    <div
                        class="task-card <?= $isDone ? 'task-done' : '' ?>"
                        id="task-<?= $task['id'] ?>"
                        data-id="<?= $task['id'] ?>"
                    >
                        <div class="task-body">
                            <!-- Checkbox de conclusão -->
                            <button
                                class="btn-toggle <?= $isDone ? 'checked' : '' ?>"
                                onclick="toggleTask(<?= $task['id'] ?>)"
                                title="<?= $isDone ? 'Reabrir' : 'Concluir' ?>"
                            >
                                <i class="bi <?= $isDone ? 'bi-check-circle-fill' : 'bi-circle' ?>"></i>
                            </button>

                            <!-- Conteúdo da tarefa -->
                            <div class="task-content">
                                <p class="task-title <?= $isDone ? 'completed' : '' ?>">
                                    <?= htmlspecialchars($task['title']) ?>
                                </p>
                                <?php if (!empty($task['description'])): ?>
                                    <p class="task-description">
                                        <?= htmlspecialchars($task['description']) ?>
                                    </p>
                                <?php endif; ?>
                                <small class="task-date">
                                    <i class="bi bi-clock me-1"></i>
                                    <?= date('d/m/Y H:i', strtotime($task['created_at'])) ?>
                                </small>
                            </div>

                            <!-- Ações -->
                            <div class="task-actions">
                                <button
                                    class="btn-action btn-edit"
                                    onclick="openEdit(<?= $task['id'] ?>, '<?= addslashes(htmlspecialchars($task['title'])) ?>', '<?= addslashes(htmlspecialchars($task['description'])) ?>')"
                                    title="Editar"
                                >
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button
                                    class="btn-action btn-delete"
                                    onclick="deleteTask(<?= $task['id'] ?>)"
                                    title="Excluir"
                                >
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</main>

<?php
// Passa os filtros atuais para o JavaScript via variável global
// Isso permite que o JS mantenha os filtros ao recarregar a lista
?>
<script>
    // window.appState = estado global compartilhado com app.js
    window.appState = {
        status: '<?= $filter['status'] ?>',
        search: '<?= addslashes($filter['search']) ?>',
        order:  '<?= $filter['order'] ?>',
    };
</script>

<?php require_once __DIR__ . '/components/footer.php'; ?>
