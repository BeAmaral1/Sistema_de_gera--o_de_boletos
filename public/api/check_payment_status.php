<?php
header('Content-Type: application/json');
require_once '../../app/asaas.php';
require_once '../../app/storage/storage.php';

try {
    $paymentId = $_GET['payment_id'] ?? '';
    
    if (empty($paymentId)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'ID da cobrança é obrigatório'
        ]);
        exit;
    }
    
    $asaas = new AsaasAPI();
    $storage = new JsonStorage();
    
    // Buscar status atual no Asaas
    $paymentResponse = $asaas->getPayment($paymentId);
    
    if (!$paymentResponse['success']) {
        echo json_encode([
            'success' => false,
            'error' => 'Erro ao consultar cobrança no Asaas: ' . ($paymentResponse['data']['errors'][0]['description'] ?? 'Erro desconhecido')
        ]);
        exit;
    }
    
    $asaasPayment = $paymentResponse['data'];
    $newStatus = $asaasPayment['status'];
    
    // Atualizar status local
    $localPayment = $storage->getPaymentByAsaasId($paymentId);
    if ($localPayment) {
        $storage->updatePayment($localPayment['id'], [
            'status' => $newStatus,
            'invoice_url' => $asaasPayment['invoiceUrl'] ?? $localPayment['invoice_url'],
            'bank_slip_url' => $asaasPayment['bankSlipUrl'] ?? $localPayment['bank_slip_url']
        ]);
    }
    
    echo json_encode([
        'success' => true,
        'status' => $newStatus,
        'payment' => $asaasPayment
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erro interno do servidor'
    ]);
}
