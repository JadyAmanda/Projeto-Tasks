# 🌸 Todo App — PHP MVC com AJAX

> Aplicação de gerenciamento de tarefas construída com PHP puro no padrão MVC, MySQL via PDO e interatividade AJAX sem dependências de framework.

---

## 📋 Índice

- [Sobre o Projeto](#-sobre-o-projeto)
- [Funcionalidades](#-funcionalidades)
- [Tecnologias](#-tecnologias)
- [Estrutura de Pastas](#-estrutura-de-pastas)
- [Instalação](#-instalação)
- [Banco de Dados](#️-banco-de-dados)
- [Como Usar](#-como-usar)
- [API Endpoints](#-api-endpoints)
- [Arquitetura MVC](#-arquitetura-mvc)
- [Boas Práticas Aplicadas](#-boas-práticas-aplicadas)

---

## 💡 Sobre o Projeto

Um **Todo App** completo desenvolvido em PHP puro seguindo o padrão arquitetural **MVC (Model-View-Controller)**. O projeto foi construído com foco em boas práticas de desenvolvimento, segurança e experiência do usuário — incluindo atualizações via **AJAX** sem recarregar a página.

O design segue uma paleta de **tons pastéis** com tipografia cuidadosa, animações suaves e responsividade total para mobile.

---

## ✨ Funcionalidades

### ✅ Básicas
- Criar tarefa (título + descrição opcional)
- Listar todas as tarefas
- Editar tarefa via modal
- Excluir tarefa com animação de saída
- Marcar tarefa como concluída / reabrir

### 🚀 Intermediárias
- Filtro por status (`Todas` / `Pendentes` / `Concluídas`)
- Busca por nome com **debounce** (aguarda parar de digitar)
- Ordenação por data (mais recentes / mais antigas)
- Contador de tarefas em tempo real no header

### ⭐ Avançadas
- **AJAX** completo com `fetch()` — zero reloads
- **Toast** de notificação visual para todas as ações
- **Modal** de edição integrado ao Bootstrap
- Animações de entrada e saída nos cards
- Escape de HTML no DOM para prevenir **XSS**
- Validação no front-end e no back-end

---

## 🛠️ Tecnologias

| Tecnologia | Versão | Uso |
|---|---|---|
| PHP | 7.4+ | Back-end, MVC, PDO |
| MySQL | 5.7+ | Banco de dados relacional |
| Bootstrap | 5.3 | Grid, Modal, Toast, responsividade |
| Bootstrap Icons | 1.11 | Ícones SVG via CSS |
| Google Fonts | — | Pacifico (título) + Nunito (corpo) |
| Fetch API | nativa | Requisições AJAX |
| XAMPP | qualquer | Ambiente local (Apache + PHP + MySQL) |

---

## 📁 Estrutura de Pastas

```
todo-app/
│
├── 📄 index.php                      ← Ponto de entrada da aplicação
├── 📄 setup.sql                      ← Script de criação do banco de dados
│
├── 📂 config/
│   └── database.php                  ← Conexão PDO centralizada
│
├── 📂 models/
│   └── Task.php                      ← Acesso ao banco (queries SQL)
│
├── 📂 controllers/
│   └── TaskController.php            ← Regras de negócio e validações
│
├── 📂 views/
│   ├── index.php                     ← View principal (formulário + lista)
│   └── components/
│       ├── header.php                ← Cabeçalho + importações CSS/fontes
│       └── footer.php                ← Rodapé + Modal + Toast + scripts JS
│
├── 📂 api/
│   └── task.php                      ← Endpoint REST para requisições AJAX
│
└── 📂 assets/
    ├── css/
    │   └── style.css                 ← Estilos personalizados (paleta pastel)
    └── js/
        └── app.js                    ← Lógica front-end e chamadas AJAX
```

---

## 🚀 Instalação

### Pré-requisitos
- [XAMPP](https://www.apachefriends.org/) instalado (Apache + PHP + MySQL)
- Navegador moderno (Chrome, Firefox, Edge)

### Passo a passo

**1. Clone ou baixe o projeto**
```bash
git clone https://github.com/seu-usuario/todo-app.git
```

**2. Mova para a pasta do servidor**

- **Windows:** `C:\xampp\htdocs\todo-app\`
- **Linux/Mac:** `/opt/lampp/htdocs/todo-app/`

**3. Inicie o XAMPP**

Abra o painel do XAMPP e inicie os módulos **Apache** e **MySQL**.

**4. Crie o banco de dados**

Acesse `http://localhost/phpmyadmin`, clique na aba **SQL**, cole o conteúdo do arquivo `setup.sql` e clique em **Executar**.

Ou via terminal:
```bash
mysql -u root -p < setup.sql
```

**5. Acesse a aplicação**

```
http://localhost/todo-app/
```

---

## 🗄️ Banco de Dados

### Configuração (`config/database.php`)

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'todo_app');
define('DB_USER', 'root');
define('DB_PASS', '');         // Altere se tiver senha no MySQL
```

### Estrutura da tabela `tasks`

```sql
CREATE TABLE tasks (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255)              NOT NULL,
    description TEXT,
    status      ENUM('pending', 'done')   DEFAULT 'pending',
    created_at  TIMESTAMP                 DEFAULT CURRENT_TIMESTAMP
);
```

| Campo | Tipo | Descrição |
|---|---|---|
| `id` | INT AUTO_INCREMENT | Identificador único |
| `title` | VARCHAR(255) | Título da tarefa (obrigatório) |
| `description` | TEXT | Descrição opcional |
| `status` | ENUM | `pending` (padrão) ou `done` |
| `created_at` | TIMESTAMP | Preenchido automaticamente |

---

## 📖 Como Usar

### Criar uma tarefa
Preencha o campo **"O que você precisa fazer?"**, adicione uma descrição opcional e clique em **Adicionar** (ou pressione `Enter`).

### Concluir / Reabrir
Clique no **ícone de círculo** à esquerda do card. A tarefa será marcada com risco e moverá seu status visualmente.

### Editar
Clique no **ícone de lápis** 🖊️. Um modal abrirá com os dados atuais para edição.

### Excluir
Clique no **ícone de lixeira** 🗑️. Uma confirmação será exibida antes de remover.

### Filtrar e Buscar
- Use os botões **Todas / Pendentes / Concluídas** para filtrar por status.
- Digite no campo de busca para filtrar por nome (busca automática após parar de digitar).
- Use o select para ordenar por **data crescente ou decrescente**.

---

## 🔌 API Endpoints

Todos os endpoints retornam **JSON** e são consumidos via `fetch()` no front-end.

| Método | URL | Ação |
|---|---|---|
| `POST` | `/api/task.php` | Criar tarefa |
| `PUT` | `/api/task.php?id={id}` | Editar tarefa |
| `PUT` | `/api/task.php?id={id}&action=toggle` | Alternar status |
| `DELETE` | `/api/task.php?id={id}` | Excluir tarefa |

### Exemplo de requisição (criar tarefa)
```javascript
fetch('/todo-app/api/task.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ title: 'Nova tarefa', description: 'Detalhes...' })
});
```

### Exemplo de resposta
```json
{
    "success": true,
    "message": "Tarefa criada com sucesso!",
    "task": {
        "id": 4,
        "title": "Nova tarefa",
        "description": "Detalhes...",
        "status": "pending",
        "created_at": "2025-01-01 12:00:00"
    },
    "counts": { "total": 4, "pending": 3, "done": 1 }
}
```

---

## 🏗️ Arquitetura MVC

```
Requisição do usuário
        │
        ▼
   index.php          ← Ponto de entrada
        │
        ▼
TaskController.php    ← Valida dados, decide o que fazer
        │
        ▼
  Task.php (Model)    ← Executa queries no banco via PDO
        │
        ▼
views/index.php       ← Renderiza o HTML com os dados
```

O **JavaScript** (`app.js`) intercepta ações do usuário e faz requisições direto para `api/task.php`, que passa pelo mesmo fluxo Controller → Model e retorna JSON.

---

## ✅ Boas Práticas Aplicadas

- **PDO com Prepared Statements** — previne SQL Injection
- **htmlspecialchars()** no PHP e escape de HTML no JS — previne XSS
- **Separação de responsabilidades** — Model não conhece a View, View não acessa o banco
- **Validação dupla** — front-end (UX) e back-end (segurança)
- **Código comentado** — cada arquivo explica o que faz e por quê
- **Nomes semânticos** — `createTask`, `toggleStatus`, `getAll`
- **Responsividade** — funciona em mobile, tablet e desktop
- **Debounce na busca** — evita requisições desnecessárias ao servidor

---

## 🎨 Paleta de Cores

| Nome | Hex | Uso |
|---|---|---|
| Rosa claro | `#FADADD` | Header, gradientes |
| Azul suave | `#CDE7F0` | Botões, acentos |
| Verde menta | `#DFF5E1` | Cards concluídos, toasts de sucesso |
| Lilás | `#E6D6F5` | Botão principal, filtro ativo |
| Bege neutro | `#F5F5DC` | Fundo base |

---

## 📄 Licença

Este projeto foi desenvolvido para fins educacionais. Sinta-se livre para usar, modificar e distribuir.

---

<p align="center">Feito com 🌸 e muito PHP</p>
