-- Schema do banco de dados para BlingBoost Landing Page
-- Execute este script para criar as tabelas necessárias

CREATE DATABASE IF NOT EXISTS blingboost_landing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE blingboost_landing;

-- Tabela de leads/contatos
CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    type ENUM('demo', 'contact', 'plan') NOT NULL,
    
    -- Campos específicos para demonstração
    plan VARCHAR(50) NULL,
    message TEXT NULL,
    
    -- Campos específicos para contato
    urgency VARCHAR(50) NULL,
    
    -- Campos específicos para plano
    business VARCHAR(255) NULL,
    website VARCHAR(255) NULL,
    domain VARCHAR(255) NULL,
    
    -- Campos de controle
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('new', 'contacted', 'qualified', 'converted', 'lost') DEFAULT 'new',
    notes TEXT NULL,
    
    -- Índices
    INDEX idx_email (email),
    INDEX idx_type (type),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Tabela de configurações
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    description VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de estatísticas de conversão
CREATE TABLE IF NOT EXISTS conversion_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    page_views INT DEFAULT 0,
    demo_requests INT DEFAULT 0,
    contact_forms INT DEFAULT 0,
    plan_signups INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_date (date)
);

-- Tabela de eventos de tracking
CREATE TABLE IF NOT EXISTS tracking_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(100) NOT NULL,
    event_properties JSON NULL,
    user_agent TEXT NULL,
    ip_address VARCHAR(45) NULL,
    referrer VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_event_name (event_name),
    INDEX idx_created_at (created_at)
);

-- Inserir configurações padrão
INSERT INTO settings (setting_key, setting_value, description) VALUES
('site_name', 'BlingBoost', 'Nome do site'),
('admin_email', 'admin@blingboost.com', 'Email do administrador'),
('smtp_host', 'smtp.gmail.com', 'Host do servidor SMTP'),
('smtp_port', '587', 'Porta do servidor SMTP'),
('smtp_username', '', 'Usuário do SMTP'),
('smtp_password', '', 'Senha do SMTP'),
('from_email', 'contato@blingboost.com', 'Email de origem'),
('from_name', 'BlingBoost', 'Nome de origem'),
('promo_end_date', '2024-12-31 23:59:59', 'Data de fim da promoção'),
('enable_tracking', '1', 'Habilitar tracking de eventos'),
('enable_emails', '1', 'Habilitar envio de emails');

-- View para estatísticas diárias
CREATE VIEW daily_stats AS
SELECT 
    DATE(created_at) as date,
    COUNT(*) as total_leads,
    SUM(CASE WHEN type = 'demo' THEN 1 ELSE 0 END) as demo_leads,
    SUM(CASE WHEN type = 'contact' THEN 1 ELSE 0 END) as contact_leads,
    SUM(CASE WHEN type = 'plan' THEN 1 ELSE 0 END) as plan_leads,
    SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted_leads
FROM leads 
GROUP BY DATE(created_at)
ORDER BY date DESC;

-- View para leads recentes
CREATE VIEW recent_leads AS
SELECT 
    id,
    name,
    email,
    type,
    status,
    created_at,
    CASE 
        WHEN type = 'demo' THEN plan
        WHEN type = 'contact' THEN urgency
        WHEN type = 'plan' THEN CONCAT(plan, ' - ', domain)
        ELSE ''
    END as details
FROM leads 
ORDER BY created_at DESC 
LIMIT 50;

-- Triggers para atualizar estatísticas
DELIMITER $$

CREATE TRIGGER after_lead_insert
AFTER INSERT ON leads
FOR EACH ROW
BEGIN
    INSERT INTO conversion_stats (date, demo_requests, contact_forms, plan_signups)
    VALUES (CURDATE(), 
            CASE WHEN NEW.type = 'demo' THEN 1 ELSE 0 END,
            CASE WHEN NEW.type = 'contact' THEN 1 ELSE 0 END,
            CASE WHEN NEW.type = 'plan' THEN 1 ELSE 0 END)
    ON DUPLICATE KEY UPDATE
        demo_requests = demo_requests + CASE WHEN NEW.type = 'demo' THEN 1 ELSE 0 END,
        contact_forms = contact_forms + CASE WHEN NEW.type = 'contact' THEN 1 ELSE 0 END,
        plan_signups = plan_signups + CASE WHEN NEW.type = 'plan' THEN 1 ELSE 0 END,
        updated_at = CURRENT_TIMESTAMP;
END$$

DELIMITER ;

-- Função para obter estatísticas do período
DELIMITER $$

CREATE FUNCTION get_stats_period(start_date DATE, end_date DATE)
RETURNS JSON
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE result JSON;
    
    SELECT JSON_OBJECT(
        'total_leads', COUNT(*),
        'demo_leads', SUM(CASE WHEN type = 'demo' THEN 1 ELSE 0 END),
        'contact_leads', SUM(CASE WHEN type = 'contact' THEN 1 ELSE 0 END),
        'plan_leads', SUM(CASE WHEN type = 'plan' THEN 1 ELSE 0 END),
        'converted_leads', SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END),
        'conversion_rate', ROUND((SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2)
    ) INTO result
    FROM leads 
    WHERE DATE(created_at) BETWEEN start_date AND end_date;
    
    RETURN result;
END$$

DELIMITER ;

-- Índices adicionais para performance
CREATE INDEX idx_leads_type_created ON leads(type, created_at);
CREATE INDEX idx_leads_status_created ON leads(status, created_at);
CREATE INDEX idx_leads_email_type ON leads(email, type);

-- Comentários nas tabelas
ALTER TABLE leads COMMENT = 'Tabela de leads capturados na landing page';
ALTER TABLE settings COMMENT = 'Configurações gerais do sistema';
ALTER TABLE conversion_stats COMMENT = 'Estatísticas de conversão por dia';
ALTER TABLE tracking_events COMMENT = 'Eventos de tracking e analytics';

-- Exemplo de queries úteis:

-- 1. Leads dos últimos 30 dias
-- SELECT * FROM leads WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) ORDER BY created_at DESC;

-- 2. Taxa de conversão por tipo
-- SELECT type, COUNT(*) as total, SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted, 
--        ROUND((SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as conversion_rate
-- FROM leads GROUP BY type;

-- 3. Estatísticas do mês atual
-- SELECT * FROM daily_stats WHERE date >= DATE_FORMAT(NOW(), '%Y-%m-01');

-- 4. Top 10 emails mais ativos
-- SELECT email, COUNT(*) as requests FROM leads GROUP BY email ORDER BY requests DESC LIMIT 10;
