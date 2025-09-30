<?php
header('Content-Type: application/json');
require_once '../../app/storage/storage.php';

try {
    $customerId = $_GET['id'] ?? '';
    
    if (empty($customerId)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'ID do cliente é obrigatório'
        ]);
        exit;
    }
    
    $storage = new JsonStorage();
    $customer = $storage->getCustomer($customerId);
    
    if (!$customer) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'Cliente não encontrado'
        ]);
        exit;
    }
    
    echo json_encode([
        'success' => true,
        'customer' => $customer
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erro interno do servidor'
    ]);
}
