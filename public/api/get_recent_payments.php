<?php
header('Content-Type: application/json');
require_once '../../app/storage/storage.php';

try {
    $storage = new JsonStorage();
    $payments = $storage->listPayments();
    $customers = $storage->listCustomers();
    
    // Criar mapa de clientes para lookup rápido
    $customerMap = [];
    foreach ($customers as $customer) {
        $customerMap[$customer['id']] = $customer;
    }
    
    // Pegar os últimos 5 pagamentos e adicionar nome do cliente
    $recentPayments = array_slice(array_reverse($payments), 0, 5);
    
    foreach ($recentPayments as &$payment) {
        $customer = $customerMap[$payment['customer_id']] ?? null;
        $payment['customer_name'] = $customer ? $customer['name'] : 'Cliente não encontrado';
    }
    
    echo json_encode([
        'success' => true,
        'payments' => $recentPayments
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erro interno do servidor'
    ]);
}
