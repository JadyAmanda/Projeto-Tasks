<?php
// ============================================================
// views/components/footer.php
// Rodapé reutilizável — fecha as tags abertas no header.php
// Inclui os scripts JS (sempre no fim do body para performance)
// ============================================================
?>

<!-- ── Toast de Notificação ──────────────────────────────── -->
<!--
    Toast = notificação visual temporária (aparece e some).
    Controlado pelo JavaScript em assets/js/app.js
-->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="app-toast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toast-message">
                <!-- Mensagem inserida via JS -->
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- ── Modal de Edição ───────────────────────────────────── -->
<!--
    Modal = janela de diálogo sobreposta à página.
    data-bs-* = atributos do Bootstrap para controle sem JS extra.
-->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content pastel-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">✏️ Editar Tarefa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit-id">
                <div class="mb-3">
                    <label for="edit-title" class="form-label fw-semibold">Título</label>
                    <input type="text" class="form-control pastel-input" id="edit-title" maxlength="255" placeholder="Título da tarefa">
                </div>
                <div class="mb-3">
                    <label for="edit-description" class="form-label fw-semibold">Descrição (opcional)</label>
                    <textarea class="form-control pastel-input" id="edit-description" rows="3" placeholder="Detalhes da tarefa..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-pastel-primary" id="btn-save-edit">
                    <i class="bi bi-check-lg me-1"></i> Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<footer class="app-footer">
    <div class="container text-center">
        <p class="mb-0">Feito com 🌸 e muito PHP</p>
    </div>
</footer>

<!--
    Bootstrap JS Bundle — inclui Popper.js (necessário para modais, dropdowns etc.)
    'bundle' = Bootstrap + Popper em um único arquivo.
    Colocamos no FIM do body para não bloquear o carregamento da página.
-->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
    crossorigin="anonymous"
></script>

<!-- JavaScript principal do projeto -->
<script src="/Projeto_Tasks/assets/js/app.js"></script>

</body>
</html>
