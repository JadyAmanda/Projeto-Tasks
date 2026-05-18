<?php
// ============================================================
// index.php (raiz do projeto)
// Ponto de entrada da aplicação — o primeiro arquivo que o
// servidor web executa quando alguém acessa /Projeto_Tasks/.
//
// Papel: instancia o Controller, pega os dados e chama a View.
// ============================================================

// Inclui o Controller (que já inclui Model e conexão)
require_once __DIR__ . '/controllers/TaskController.php';

// Instancia o Controller e obtém os dados para a view
$controller = new TaskController();
$data       = $controller->index(); // Retorna ['tasks', 'counts', 'filter']

// Extrai as chaves do array como variáveis PHP:
// $data['tasks']  → $tasks
// $data['counts'] → $counts
// $data['filter'] → $filter
// extract() é seguro aqui pois os dados vêm do nosso próprio Controller.
extract($data);

// Carrega a View — que agora tem acesso às variáveis $tasks, $counts e $filter
require_once __DIR__ . '/views/index.php';
