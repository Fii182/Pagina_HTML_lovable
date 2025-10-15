<?php
/**
 * Arquivo de Configuração - BlingBoost Landing Page
 * Personalize aqui as principais configurações do site
 */

// ===== CONFIGURAÇÕES GERAIS =====
define('SITE_NAME', 'BlingBoost');
define('SITE_URL', 'https://seu-site.com');
define('SITE_EMAIL', 'contato@blingboost.com');
define('SITE_PHONE', '(11) 99999-9999');
define('SITE_PHONE_LINK', '5511999999999');

// ===== CONFIGURAÇÕES DE EMAIL =====
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'seu-email@gmail.com');
define('SMTP_PASSWORD', 'sua-senha-app');
define('SMTP_SECURE', 'tls'); // tls ou ssl
define('FROM_EMAIL', 'contato@blingboost.com');
define('FROM_NAME', 'BlingBoost');

// ===== CONFIGURAÇÕES DO BANCO DE DADOS =====
define('DB_HOST', 'localhost');
define('DB_NAME', 'blingboost_landing');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ===== CONFIGURAÇÕES DE ANALYTICS =====
define('GA_TRACKING_ID', 'G-XXXXXXXXXX');
define('FACEBOOK_PIXEL_ID', 'XXXXXXXXXX');
define('GOOGLE_TAG_MANAGER_ID', 'GTM-XXXXXXX');

// ===== CONFIGURAÇÕES DE PROMOÇÃO =====
define('PROMO_ENABLED', true);
define('PROMO_END_DATE', '2024-12-31 23:59:59');
define('DISCOUNT_PERCENTAGE', 40);

// ===== PREÇOS DOS PLANOS =====
define('PLAN_LOJINHA_PRICE', 49);
define('PLAN_LOJINHA_ORIGINAL', 89);
define('PLAN_BUSINESS_PRICE', 89);
define('PLAN_BUSINESS_ORIGINAL', 149);

// ===== CONFIGURAÇÕES DE FORMULÁRIO =====
define('ENABLE_CAPTCHA', false);
define('CAPTCHA_SITE_KEY', '');
define('CAPTCHA_SECRET_KEY', '');
define('REQUIRE_EMAIL_VERIFICATION', false);

// ===== CONFIGURAÇÕES DE SEGURANÇA =====
define('ENABLE_RATE_LIMITING', true);
define('MAX_REQUESTS_PER_HOUR', 10);
define('ALLOWED_IPS', []); // Array de IPs permitidos (vazio = todos)

// ===== CONFIGURAÇÕES DE NOTIFICAÇÃO =====
define('ADMIN_EMAIL', 'admin@blingboost.com');
define('NOTIFY_ADMIN_ON_LEAD', true);
define('NOTIFY_CLIENT_ON_SUBMIT', true);

// ===== CONFIGURAÇÕES DE REDIRECIONAMENTO =====
define('SUCCESS_REDIRECT_URL', '');
define('ERROR_REDIRECT_URL', '');

// ===== CONFIGURAÇÕES DE LOG =====
define('ENABLE_LOGGING', true);
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR
define('LOG_FILE', 'logs/app.log');

// ===== CONFIGURAÇÕES DE CACHE =====
define('ENABLE_CACHE', true);
define('CACHE_DURATION', 3600); // em segundos

// ===== CONFIGURAÇÕES DE DESENVOLVIMENTO =====
define('DEBUG_MODE', false);
define('SHOW_ERRORS', false);
define('ENABLE_PROFILING', false);

// ===== CONFIGURAÇÕES DE INTEGRAÇÃO =====
define('ENABLE_WEBHOOKS', false);
define('WEBHOOK_URL', '');
define('WEBHOOK_SECRET', '');

// ===== CONFIGURAÇÕES DE EMAIL MARKETING =====
define('MAILCHIMP_API_KEY', '');
define('MAILCHIMP_LIST_ID', '');
define('RD_STATION_TOKEN', '');
define('RD_STATION_IDENTIFIER', '');

// ===== CONFIGURAÇÕES DE PAGAMENTO =====
define('PAYMENT_GATEWAY', 'stripe'); // stripe, pagseguro, mercadopago
define('STRIPE_PUBLIC_KEY', '');
define('STRIPE_SECRET_KEY', '');
define('PAGSEGURO_EMAIL', '');
define('PAGSEGURO_TOKEN', '');
define('MERCADOPAGO_ACCESS_TOKEN', '');

// ===== CONFIGURAÇÕES DE DOMÍNIO =====
define('DOMAIN_EXTENSION', '.com.br');
define('DOMAIN_PROVIDER', 'registro.br');
define('HOSTING_PROVIDER', 'Locaweb');

// ===== CONFIGURAÇÕES DE BACKUP =====
define('ENABLE_AUTO_BACKUP', true);
define('BACKUP_FREQUENCY', 'daily'); // daily, weekly, monthly
define('BACKUP_RETENTION_DAYS', 30);

// ===== CONFIGURAÇÕES DE PERFORMANCE =====
define('ENABLE_GZIP', true);
define('ENABLE_MINIFICATION', true);
define('ENABLE_CDN', false);
define('CDN_URL', '');

// ===== CONFIGURAÇÕES DE SEO =====
define('META_TITLE', 'Sua Loja Online Completa em 1 Clique - WordPress + WooCommerce + Bling');
define('META_DESCRIPTION', 'WordPress + WooCommerce + Bling integrados. Gestão automática de estoque, pedidos e notas fiscais. Comece a vender hoje!');
define('META_KEYWORDS', 'loja online, e-commerce, wordpress, woocommerce, bling, nfe, estoque, vendas');
define('OG_IMAGE', 'assets/og-image.jpg');
define('TWITTER_CARD', 'summary_large_image');

// ===== CONFIGURAÇÕES DE COOKIES =====
define('ENABLE_COOKIE_BANNER', true);
define('COOKIE_POLICY_URL', '/politica-cookies');
define('PRIVACY_POLICY_URL', '/politica-privacidade');
define('TERMS_URL', '/termos-uso');

// ===== CONFIGURAÇÕES DE IDIOMA =====
define('DEFAULT_LANGUAGE', 'pt-BR');
define('SUPPORTED_LANGUAGES', ['pt-BR', 'en-US']);

// ===== CONFIGURAÇÕES DE TIMEZONE =====
date_default_timezone_set('America/Sao_Paulo');

// ===== CONFIGURAÇÕES DE SESSÃO =====
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));

// ===== FUNÇÕES AUXILIARES =====
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

function isDebugMode() {
    return getConfig('DEBUG_MODE', false);
}

function isProduction() {
    return !isDebugMode();
}

function getSiteUrl() {
    return getConfig('SITE_URL', 'http://localhost');
}

function getAdminEmail() {
    return getConfig('ADMIN_EMAIL', 'admin@blingboost.com');
}

function getPromoEndDate() {
    return getConfig('PROMO_END_DATE', '2024-12-31 23:59:59');
}

function isPromoActive() {
    if (!getConfig('PROMO_ENABLED', true)) {
        return false;
    }
    
    $endDate = strtotime(getPromoEndDate());
    return time() < $endDate;
}

function getDiscountPercentage() {
    return getConfig('DISCOUNT_PERCENTAGE', 40);
}

// ===== CONFIGURAÇÕES DE AMBIENTE =====
$environment = 'production'; // development, staging, production

switch ($environment) {
    case 'development':
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
        break;
        
    case 'staging':
        ini_set('display_errors', 0);
        ini_set('log_errors', 1);
        error_reporting(E_ALL);
        break;
        
    case 'production':
        ini_set('display_errors', 0);
        ini_set('log_errors', 1);
        error_reporting(E_ERROR | E_WARNING | E_PARSE);
        break;
}

// ===== CONFIGURAÇÕES DE LOG =====
if (getConfig('ENABLE_LOGGING', true)) {
    $logFile = getConfig('LOG_FILE', 'logs/app.log');
    if (!is_dir(dirname($logFile))) {
        mkdir(dirname($logFile), 0755, true);
    }
    ini_set('log_errors', 1);
    ini_set('error_log', $logFile);
}

// ===== CONFIGURAÇÕES DE SEGURANÇA =====
if (getConfig('ENABLE_RATE_LIMITING', true)) {
    // Implementar rate limiting aqui se necessário
}

// ===== CONFIGURAÇÕES DE CACHE =====
if (getConfig('ENABLE_CACHE', true)) {
    // Implementar sistema de cache aqui se necessário
}

// ===== CONFIGURAÇÕES DE HEADERS DE SEGURANÇA =====
if (isProduction()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    if (isset($_SERVER['HTTPS'])) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// ===== CONFIGURAÇÕES DE CORS =====
if (isDebugMode()) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
}

// ===== VALIDAÇÃO DE CONFIGURAÇÕES =====
function validateConfig() {
    $required = [
        'SITE_NAME', 'SITE_EMAIL', 'FROM_EMAIL', 'FROM_NAME'
    ];
    
    $missing = [];
    foreach ($required as $config) {
        if (!defined($config) || empty(constant($config))) {
            $missing[] = $config;
        }
    }
    
    if (!empty($missing)) {
        if (isDebugMode()) {
            throw new Exception('Configurações obrigatórias não definidas: ' . implode(', ', $missing));
        } else {
            error_log('Configurações obrigatórias não definidas: ' . implode(', ', $missing));
        }
    }
}

// Executar validação
validateConfig();

// ===== CONFIGURAÇÕES DINÂMICAS =====
// Estas configurações podem ser alteradas em tempo de execução
$dynamicConfig = [
    'current_promo_discount' => getDiscountPercentage(),
    'promo_active' => isPromoActive(),
    'site_version' => '1.0.0',
    'last_updated' => date('Y-m-d H:i:s'),
    'timezone' => date_default_timezone_get()
];

// ===== EXPORTAR CONFIGURAÇÕES PARA JAVASCRIPT =====
if (isset($_GET['config']) && $_GET['config'] === 'js') {
    header('Content-Type: application/javascript');
    echo 'window.CONFIG = ' . json_encode($dynamicConfig, JSON_PRETTY_PRINT) . ';';
    exit;
}

// ===== CONFIGURAÇÕES DE DESENVOLVIMENTO =====
if (isDebugMode()) {
    // Mostrar informações de debug
    if (isset($_GET['debug']) && $_GET['debug'] === 'info') {
        phpinfo();
        exit;
    }
    
    // Mostrar configurações ativas
    if (isset($_GET['debug']) && $_GET['debug'] === 'config') {
        header('Content-Type: application/json');
        echo json_encode($dynamicConfig, JSON_PRETTY_PRINT);
        exit;
    }
}
?>
