<?php
header('Content-Type: application/json');
require_once '../../app/storage/storage.php';

try {
    $paymentId = $_GET['id'] ?? '';
    
    if (empty($paymentId)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'ID da cobrança é obrigatório'
        ]);
        exit;
    }
    
    $storage = new JsonStorage();
    $payment = $storage->getPayment($paymentId);
    
    if (!$payment) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'Cobrança não encontrada'
        ]);
        exit;
    }
    
    // Buscar dados do cliente
    $customer = $storage->getCustomer($payment['customer_id']);
    $payment['customer_name'] = $customer ? $customer['name'] : 'Cliente não encontrado';
    
    echo json_encode([
        'success' => true,
        'payment' => $payment
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erro interno do servidor'
    ]);
}
