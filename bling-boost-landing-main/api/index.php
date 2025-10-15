<?php
/**
 * API Backend para Landing Page BlingBoost
 * Processa formulários e envia emails
 */

// Configurações
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações de email
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'seu-email@gmail.com');
define('SMTP_PASSWORD', 'sua-senha-app');
define('FROM_EMAIL', 'contato@blingboost.com');
define('FROM_NAME', 'BlingBoost');

// Configurações do banco de dados (opcional)
define('DB_HOST', 'localhost');
define('DB_NAME', 'blingboost_landing');
define('DB_USER', 'root');
define('DB_PASS', '');

// Função para enviar email
function sendEmail($to, $subject, $body, $isHTML = true) {
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-Type: ' . ($isHTML ? 'text/html' : 'text/plain') . '; charset=UTF-8';
    $headers[] = 'From: ' . FROM_NAME . ' <' . FROM_EMAIL . '>';
    $headers[] = 'Reply-To: ' . FROM_EMAIL;
    $headers[] = 'X-Mailer: PHP/' . phpversion();
    
    return mail($to, $subject, $body, implode("\r\n", $headers));
}

// Função para validar email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Função para validar telefone
function validatePhone($phone) {
    $phone = preg_replace('/\D/', '', $phone);
    return strlen($phone) >= 10 && strlen($phone) <= 11;
}

// Função para sanitizar dados
function sanitizeData($data) {
    if (is_array($data)) {
        return array_map('sanitizeData', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Função para salvar no banco de dados (opcional)
function saveToDatabase($table, $data) {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $pdo->prepare($sql);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}

// Função para processar formulário de demonstração
function processDemoForm($data) {
    $errors = [];
    
    // Validações
    if (empty($data['name'])) {
        $errors[] = 'Nome é obrigatório';
    }
    
    if (empty($data['email']) || !validateEmail($data['email'])) {
        $errors[] = 'Email válido é obrigatório';
    }
    
    if (empty($data['phone']) || !validatePhone($data['phone'])) {
        $errors[] = 'Telefone válido é obrigatório';
    }
    
    if (empty($data['plan'])) {
        $errors[] = 'Plano é obrigatório';
    }
    
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    // Sanitizar dados
    $data = sanitizeData($data);
    
    // Preparar dados para salvar
    $dbData = [
        'name' => $data['name'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'plan' => $data['plan'],
        'message' => $data['message'] ?? '',
        'created_at' => date('Y-m-d H:i:s'),
        'type' => 'demo'
    ];
    
    // Salvar no banco (opcional)
    // saveToDatabase('leads', $dbData);
    
    // Enviar email para admin
    $adminSubject = "Nova Solicitação de Demonstração - {$data['name']}";
    $adminBody = "
    <h2>Nova Solicitação de Demonstração</h2>
    <p><strong>Nome:</strong> {$data['name']}</p>
    <p><strong>Email:</strong> {$data['email']}</p>
    <p><strong>Telefone:</strong> {$data['phone']}</p>
    <p><strong>Plano de Interesse:</strong> {$data['plan']}</p>
    <p><strong>Mensagem:</strong> " . nl2br($data['message'] ?? 'Nenhuma mensagem') . "</p>
    <p><strong>Data:</strong> " . date('d/m/Y H:i:s') . "</p>
    ";
    
    // Enviar email de confirmação para o cliente
    $clientSubject = "Demonstração Agendada - BlingBoost";
    $clientBody = "
    <h2>Olá {$data['name']}!</h2>
    <p>Recebemos sua solicitação de demonstração e entraremos em contato em breve.</p>
    <p><strong>Resumo da sua solicitação:</strong></p>
    <ul>
        <li>Plano: {$data['plan']}</li>
        <li>Data: " . date('d/m/Y H:i:s') . "</li>
    </ul>
    <p>Nossa equipe entrará em contato em até 2 horas para agendar sua demonstração personalizada.</p>
    <p>Atenciosamente,<br>Equipe BlingBoost</p>
    ";
    
    $adminEmailSent = sendEmail('admin@blingboost.com', $adminSubject, $adminBody);
    $clientEmailSent = sendEmail($data['email'], $clientSubject, $clientBody);
    
    return [
        'success' => $adminEmailSent && $clientEmailSent,
        'message' => 'Demonstração agendada com sucesso!'
    ];
}

// Função para processar formulário de contato
function processContactForm($data) {
    $errors = [];
    
    // Validações
    if (empty($data['name'])) {
        $errors[] = 'Nome é obrigatório';
    }
    
    if (empty($data['email']) || !validateEmail($data['email'])) {
        $errors[] = 'Email válido é obrigatório';
    }
    
    if (empty($data['phone']) || !validatePhone($data['phone'])) {
        $errors[] = 'Telefone válido é obrigatório';
    }
    
    if (empty($data['urgency'])) {
        $errors[] = 'Urgência é obrigatória';
    }
    
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    // Sanitizar dados
    $data = sanitizeData($data);
    
    // Preparar dados para salvar
    $dbData = [
        'name' => $data['name'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'urgency' => $data['urgency'],
        'message' => $data['message'] ?? '',
        'created_at' => date('Y-m-d H:i:s'),
        'type' => 'contact'
    ];
    
    // Salvar no banco (opcional)
    // saveToDatabase('leads', $dbData);
    
    // Enviar email para admin
    $adminSubject = "Nova Mensagem de Contato - {$data['name']}";
    $adminBody = "
    <h2>Nova Mensagem de Contato</h2>
    <p><strong>Nome:</strong> {$data['name']}</p>
    <p><strong>Email:</strong> {$data['email']}</p>
    <p><strong>Telefone:</strong> {$data['phone']}</p>
    <p><strong>Quando quer começar:</strong> {$data['urgency']}</p>
    <p><strong>Mensagem:</strong> " . nl2br($data['message'] ?? 'Nenhuma mensagem') . "</p>
    <p><strong>Data:</strong> " . date('d/m/Y H:i:s') . "</p>
    ";
    
    // Enviar email de confirmação para o cliente
    $clientSubject = "Mensagem Recebida - BlingBoost";
    $clientBody = "
    <h2>Olá {$data['name']}!</h2>
    <p>Recebemos sua mensagem e entraremos em contato em breve.</p>
    <p><strong>Resumo da sua mensagem:</strong></p>
    <ul>
        <li>Urgência: {$data['urgency']}</li>
        <li>Data: " . date('d/m/Y H:i:s') . "</li>
    </ul>
    <p>Nossa equipe especializada entrará em contato em até 2 horas para esclarecer suas dúvidas.</p>
    <p>Atenciosamente,<br>Equipe BlingBoost</p>
    ";
    
    $adminEmailSent = sendEmail('admin@blingboost.com', $adminSubject, $adminBody);
    $clientEmailSent = sendEmail($data['email'], $clientSubject, $clientBody);
    
    return [
        'success' => $adminEmailSent && $clientEmailSent,
        'message' => 'Mensagem enviada com sucesso!'
    ];
}

// Função para processar formulário de plano
function processPlanForm($data) {
    $errors = [];
    
    // Validações
    if (empty($data['name'])) {
        $errors[] = 'Nome é obrigatório';
    }
    
    if (empty($data['email']) || !validateEmail($data['email'])) {
        $errors[] = 'Email válido é obrigatório';
    }
    
    if (empty($data['phone']) || !validatePhone($data['phone'])) {
        $errors[] = 'Telefone válido é obrigatório';
    }
    
    if (empty($data['business'])) {
        $errors[] = 'Nome da empresa é obrigatório';
    }
    
    if (empty($data['domain'])) {
        $errors[] = 'Domínio é obrigatório';
    }
    
    if (empty($data['plan'])) {
        $errors[] = 'Plano é obrigatório';
    }
    
    if (empty($data['terms'])) {
        $errors[] = 'Aceite dos termos é obrigatório';
    }
    
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    // Sanitizar dados
    $data = sanitizeData($data);
    
    // Preparar dados para salvar
    $dbData = [
        'name' => $data['name'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'business' => $data['business'],
        'website' => $data['website'] ?? '',
        'domain' => $data['domain'],
        'plan' => $data['plan'],
        'created_at' => date('Y-m-d H:i:s'),
        'type' => 'plan'
    ];
    
    // Salvar no banco (opcional)
    // saveToDatabase('leads', $dbData);
    
    // Enviar email para admin
    $adminSubject = "Nova Assinatura - {$data['name']} - Plano {$data['plan']}";
    $adminBody = "
    <h2>Nova Assinatura Recebida!</h2>
    <p><strong>Cliente:</strong> {$data['name']}</p>
    <p><strong>Email:</strong> {$data['email']}</p>
    <p><strong>Telefone:</strong> {$data['phone']}</p>
    <p><strong>Empresa:</strong> {$data['business']}</p>
    <p><strong>Website Atual:</strong> " . ($data['website'] ?: 'Não informado') . "</p>
    <p><strong>Domínio Desejado:</strong> {$data['domain']}.com.br</p>
    <p><strong>Plano:</strong> {$data['plan']}</p>
    <p><strong>Data:</strong> " . date('d/m/Y H:i:s') . "</p>
    <p><strong>Ação:</strong> Processar assinatura e configurar ambiente</p>
    ";
    
    // Enviar email de confirmação para o cliente
    $clientSubject = "Assinatura Confirmada - BlingBoost";
    $clientBody = "
    <h2>Parabéns {$data['name']}!</h2>
    <p>Sua assinatura foi processada com sucesso!</p>
    <p><strong>Resumo da sua assinatura:</strong></p>
    <ul>
        <li>Plano: {$data['plan']}</li>
        <li>Domínio: {$data['domain']}.com.br</li>
        <li>Empresa: {$data['business']}</li>
        <li>Data: " . date('d/m/Y H:i:s') . "</li>
    </ul>
    <p><strong>Próximos passos:</strong></p>
    <ol>
        <li>Nossa equipe configurará seu ambiente em até 24 horas</li>
        <li>Você receberá um email com acesso ao painel</li>
        <li>Agendaremos uma call de onboarding personalizada</li>
    </ol>
    <p>Qualquer dúvida, entre em contato conosco!</p>
    <p>Atenciosamente,<br>Equipe BlingBoost</p>
    ";
    
    $adminEmailSent = sendEmail('admin@blingboost.com', $adminSubject, $adminBody);
    $clientEmailSent = sendEmail($data['email'], $clientSubject, $clientBody);
    
    return [
        'success' => $adminEmailSent && $clientEmailSent,
        'message' => 'Assinatura processada com sucesso!'
    ];
}

// Processar requisição
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        $input = $_POST;
    }
    
    $endpoint = $input['endpoint'] ?? '';
    
    switch ($endpoint) {
        case 'demo':
            $result = processDemoForm($input);
            break;
            
        case 'contact':
            $result = processContactForm($input);
            break;
            
        case 'plan':
            $result = processPlanForm($input);
            break;
            
        default:
            throw new Exception('Endpoint não encontrado');
    }
    
    echo json_encode($result);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor: ' . $e->getMessage()
    ]);
    
    error_log("API Error: " . $e->getMessage());
}
?>
