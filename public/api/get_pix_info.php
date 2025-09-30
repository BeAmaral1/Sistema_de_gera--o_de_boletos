<?php
header('Content-Type: application/json');
require_once '../../app/asaas.php';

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
    $pixResponse = $asaas->getPixQrCode($paymentId);
    
    if (!$pixResponse['success']) {
        echo json_encode([
            'success' => false,
            'error' => 'Erro ao buscar informações do PIX: ' . ($pixResponse['data']['errors'][0]['description'] ?? 'Erro desconhecido')
        ]);
        exit;
    }
    
    echo json_encode([
        'success' => true,
        'pixInfo' => $pixResponse['data']
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erro interno do servidor'
    ]);
}
