// ============================================================
// assets/js/app.js
// Lógica do lado do cliente (frontend).
// Usa a Fetch API para se comunicar com api/task.php sem reload.
// ============================================================

// ── Constantes ────────────────────────────────────────────────
// Caminho base da API — ajuste se o proxamjeto estiver em outro diretório
const API_URL = '/Projeto_Tasks/api/task.php';

// ── Estado da aplicação ────────────────────────────────────────
// window.appState é definido na view (views/index.php) com os filtros atuais
const state = window.appState || { status: 'all', search: '', order: 'desc' };

// ── Utilitários ────────────────────────────────────────────────

/**
 * Exibe um Toast de notificação.
 * @param {string} message - Texto da mensagem
 * @param {string} type    - 'success' | 'error' | 'info'
 */
function showToast(message, type = 'success') {
    const toastEl  = document.getElementById('app-toast');
    const toastMsg = document.getElementById('toast-message');

    // Remove classes anteriores e adiciona a nova
    toastEl.className = `toast align-items-center border-0 toast-${type}`;
    toastMsg.textContent = message;

    // Bootstrap Toast API: instancia e exibe
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}

/**
 * Atualiza os contadores no header.
 * @param {Object} counts - { total, pending, done }
 */
function updateCounters(counts) {
    if (!counts) return;

    // Animação de "pulso" nos números ao atualizar
    ['total', 'pending', 'done'].forEach(key => {
        const el = document.getElementById(`count-${key}`);
        if (el) {
            el.textContent = counts[key] ?? 0;
            el.style.transform = 'scale(1.3)';
            // setTimeout = executa após um pequeno delay (para a animação ser visível)
            setTimeout(() => { el.style.transform = 'scale(1)'; }, 200);
        }
    });
}

/**
 * Requisição genérica à API.
 * Encapsula o fetch() com tratamento de erro centralizado.
 *
 * @param {string} url     - URL da requisição
 * @param {Object} options - Opções do fetch (method, body, etc.)
 * @returns {Promise<Object>} - Dados da resposta em JSON
 */
async function apiRequest(url, options = {}) {
    try {
        const response = await fetch(url, {
            headers: { 'Content-Type': 'application/json' },
            ...options, // Spread: mescla as opções passadas
        });

        const data = await response.json();
        return data;
    } catch (err) {
        console.error('Erro na requisição:', err);
        return { success: false, message: 'Erro de conexão com o servidor.' };
    }
}

// ── Funções CRUD ───────────────────────────────────────────────

/**
 * Cria uma nova tarefa ao clicar em "Adicionar".
 */
async function addTask() {
    const titleInput = document.getElementById('new-title');
    const descInput  = document.getElementById('new-description');

    const title       = titleInput.value.trim();
    const description = descInput.value.trim();

    // Validação no front-end (além da validação no back-end)
    if (!title) {
        titleInput.classList.add('is-invalid');
        titleInput.focus();
        return;
    }

    titleInput.classList.remove('is-invalid');

    // Desabilita o botão enquanto aguarda a resposta
    const btn = document.getElementById('btn-add');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Salvando...';

    const data = await apiRequest(API_URL, {
        method: 'POST',
        body: JSON.stringify({ title, description }),
    });

    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-plus-lg me-1"></i> Adicionar';

    if (data.success) {
        titleInput.value = '';
        descInput.value  = '';
        showToast(data.message, 'success');
        updateCounters(data.counts);
        prependTaskCard(data.task); // Adiciona o card sem recarregar
    } else {
        showToast(data.message, 'error');
    }
}

/**
 * Alterna o status de uma tarefa (concluída para pendente).
 * @param {number} id - ID da tarefa
 */
async function toggleTask(id) {
    const data = await apiRequest(`${API_URL}?id=${id}&action=toggle`, {
        method: 'PUT',
    });

    if (data.success) {
        showToast(data.message, 'info');
        updateCounters(data.counts);
        updateTaskCard(data.task); // Atualiza o card (visualmente)
    } else {
        showToast(data.message, 'error');
    }
}

/**
 * Remove uma tarefa com animação de saída.
 * @param {number} id - ID da tarefa
 */
async function deleteTask(id) {
    // Confirmação simples antes de deletar
    if (!confirm('Tem certeza que deseja excluir esta tarefa?')) return;

    // Inicia a animação de saída imediatamente (UX mais responsiva)
    const card = document.getElementById(`task-${id}`);
    if (card) card.classList.add('removing');

    const data = await apiRequest(`${API_URL}?id=${id}`, {
        method: 'DELETE',
    });

    if (data.success) {
        // Aguarda a animação terminar antes de remover do DOM
        setTimeout(() => {
            if (card) card.remove();
            checkEmptyState();
        }, 300);

        showToast(data.message, 'info');
        updateCounters(data.counts);
    } else {
        // Se falhou, cancela a animação
        if (card) card.classList.remove('removing');
        showToast(data.message, 'error');
    }
}

/**
 * Abre o modal de edição preenchido com os dados da tarefa.
 * @param {number} id          - ID da tarefa
 * @param {string} title       - Título atual
 * @param {string} description - Descrição atual
 */
function openEdit(id, title, description) {
    document.getElementById('edit-id').value          = id;
    document.getElementById('edit-title').value       = title;
    document.getElementById('edit-description').value = description;

    // Bootstrap Modal API: abre o modal
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}

/**
 * Salva as alterações da tarefa editada no modal.
 */
async function saveEdit() {
    const id          = document.getElementById('edit-id').value;
    const title       = document.getElementById('edit-title').value.trim();
    const description = document.getElementById('edit-description').value.trim();

    if (!title) {
        document.getElementById('edit-title').classList.add('is-invalid');
        return;
    }

    const data = await apiRequest(`${API_URL}?id=${id}`, {
        method: 'PUT',
        body: JSON.stringify({ title, description }),
    });

    if (data.success) {
        // Fecha o modal
        bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
        showToast(data.message, 'success');
        updateTaskCard(data.task); // Atualiza o card no DOM
    } else {
        showToast(data.message, 'error');
    }
}

// ── Manipulação do DOM ─────────────────────────────────────────

/**
 * Gera o HTML de um card de tarefa.
 * Template literal: cria strings HTML com expressões JS embutidas.
 */
function buildTaskCardHTML(task) {
    const isDone = task.status === 'done';
    const date   = new Date(task.created_at).toLocaleString('pt-BR');

    return `
        <div class="task-body">
            <button
                class="btn-toggle ${isDone ? 'checked' : ''}"
                onclick="toggleTask(${task.id})"
                title="${isDone ? 'Reabrir' : 'Concluir'}"
            >
                <i class="bi ${isDone ? 'bi-check-circle-fill' : 'bi-circle'}"></i>
            </button>
            <div class="task-content">
                <p class="task-title ${isDone ? 'completed' : ''}">${escapeHtml(task.title)}</p>
                ${task.description ? `<p class="task-description">${escapeHtml(task.description)}</p>` : ''}
                <small class="task-date">
                    <i class="bi bi-clock me-1"></i>${date}
                </small>
            </div>
            <div class="task-actions">
                <button
                    class="btn-action btn-edit"
                    onclick="openEdit(${task.id}, '${escapeSingle(task.title)}', '${escapeSingle(task.description ?? '')}')"
                    title="Editar"
                >
                    <i class="bi bi-pencil-fill"></i>
                </button>
                <button
                    class="btn-action btn-delete"
                    onclick="deleteTask(${task.id})"
                    title="Excluir"
                >
                    <i class="bi bi-trash-fill"></i>
                </button>
            </div>
        </div>
    `;
}

/**
 * Adiciona um novo card no topo da lista (sem reload).
 */
function prependTaskCard(task) {
    const list = document.getElementById('tasks-list');

    // Remove o estado vazio se existir
    const emptyState = list.querySelector('.empty-state');
    if (emptyState) emptyState.remove();

    const card = document.createElement('div');
    card.className = 'task-card';
    card.id        = `task-${task.id}`;
    card.dataset.id = task.id;
    card.innerHTML  = buildTaskCardHTML(task);

    // insertAdjacentElement: mais eficiente que innerHTML para inserções
    list.insertAdjacentElement('afterbegin', card);
}

/**
 * Atualiza um card existente no DOM com os novos dados.
 */
function updateTaskCard(task) {
    const card = document.getElementById(`task-${task.id}`);
    if (!card) return;

    const isDone = task.status === 'done';

    // Atualiza classes do card
    card.className = `task-card ${isDone ? 'task-done' : ''}`;
    card.innerHTML = buildTaskCardHTML(task);
}

/**
 * Exibe o estado vazio se não houver mais tarefas.
 */
function checkEmptyState() {
    const list  = document.getElementById('tasks-list');
    const cards = list.querySelectorAll('.task-card');

    if (cards.length === 0) {
        list.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">🌸</div>
                <p>Nenhuma tarefa encontrada.</p>
                <small>Crie sua primeira tarefa acima!</small>
            </div>
        `;
    }
}

// ── Segurança: escape de HTML ──────────────────────────────────
// Previne XSS ao inserir dados do usuário no DOM via innerHTML.

const escapeMap = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, m => escapeMap[m]);
}

function escapeSingle(str) {
    return String(str).replace(/'/g, "\\'").replace(/\n/g, ' ');
}

// ── Filtros e Busca ────────────────────────────────────────────
// Recarregar a página passando parâmetros via query string.
// Simples e eficiente para filtros server-side.

function applyFilters() {
    const params = new URLSearchParams({
        status: state.status,
        search: state.search,
        order:  state.order,
    });
    // Recarrega com os filtros aplicados
    window.location.href = `/Projeto_Tasks/?${params.toString()}`;
}

// ── Event Listeners ────────────────────────────────────────────
// Executa após o DOM estar completamente carregado

document.addEventListener('DOMContentLoaded', () => {

    // Botão Adicionar
    document.getElementById('btn-add')?.addEventListener('click', addTask);

    // Enter no campo de título
    document.getElementById('new-title')?.addEventListener('keypress', e => {
        if (e.key === 'Enter') addTask();
    });

    // Botão Salvar edição no modal
    document.getElementById('btn-save-edit')?.addEventListener('click', saveEdit);

    // Enter no campo de edição
    document.getElementById('edit-title')?.addEventListener('keypress', e => {
        if (e.key === 'Enter') saveEdit();
    });

    // Botões de filtro por status
    document.querySelectorAll('.btn-filter').forEach(btn => {
        btn.addEventListener('click', () => {
            state.status = btn.dataset.filter;

            // Remove 'active' de todos e adiciona no clicado
            document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            applyFilters();
        });
    });

    // Campo de busca — debounce: aguarda 400ms após parar de digitar
    let searchTimeout;
    document.getElementById('search-input')?.addEventListener('input', e => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            state.search = e.target.value.trim();
            applyFilters();
        }, 400);
    });

    // Select de ordenação
    document.getElementById('order-select')?.addEventListener('change', e => {
        state.order = e.target.value;
        applyFilters();
    });

    // Remove 'is-invalid' ao digitar
    document.getElementById('edit-title')?.addEventListener('input', e => {
        e.target.classList.remove('is-invalid');
    });

    document.getElementById('new-title')?.addEventListener('input', e => {
        e.target.classList.remove('is-invalid');
    });
});
