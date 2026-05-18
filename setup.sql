-- ============================================================
-- setup.sql
-- Execute este arquivo para criar o banco e a tabela.
-- No phpMyAdmin: aba "SQL" → cole e execute.
-- No terminal: mysql -u root -p < setup.sql
-- ============================================================

-- Cria o banco de dados (se não existir)
CREATE DATABASE IF NOT EXISTS todo_app
    CHARACTER SET utf8mb4        -- suporta emojis e caracteres especiais
    COLLATE utf8mb4_unicode_ci;  -- ordenação correta para PT-BR

-- Seleciona o banco para usar
USE todo_app;

-- Cria a tabela de tarefas
CREATE TABLE IF NOT EXISTS tasks (
    id          INT AUTO_INCREMENT PRIMARY KEY,   -- chave primária auto-incrementada
    title       VARCHAR(255)    NOT NULL,          -- título obrigatório
    description TEXT,                             -- descrição opcional
    status      ENUM('pending', 'done')           -- apenas dois valores possíveis
                DEFAULT 'pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- preenchido automaticamente
);

-- Dados de exemplo para começar (opcional)
INSERT INTO tasks (title, description, status) VALUES
    ('Comprar café ☕', 'Café especial, grão médio', 'pending'),
    ('Estudar PHP MVC', 'Revisar controllers e models', 'done'),
    ('Fazer o deploy 🚀', 'Subir para o servidor de produção', 'pending');
