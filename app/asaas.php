<?php
require_once __DIR__ . '/../config.php';

/**
 * Classe para integração com API Asaas
 */
class AsaasAPI {
    
    private $baseUrl;
    private $headers;
    
    public function __construct() {
        $this->baseUrl = ASAAS_BASE_URL;
        $this->headers = getAsaasHeaders();
    }
    
    /**
     * Fazer requisição cURL para API Asaas
     */
    private function makeRequest($endpoint, $method = 'GET', $data = null) {
        $url = $this->baseUrl . $endpoint;
        
        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $this->headers,
        ]);
        
        if ($data && in_array($method, ['POST', 'PUT'])) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        
        curl_close($curl);
        
        if ($error) {
            return ['error' => 'cURL Error: ' . $error];
        }
        
        $decodedResponse = json_decode($response, true);
        
        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'data' => $decodedResponse
        ];
    }
    
    /**
     * Criar cliente no Asaas
     */
    public function createCustomer($customerData) {
        $requiredFields = ['name', 'cpfCnpj'];
        
        foreach ($requiredFields as $field) {
            if (empty($customerData[$field])) {
                return ['error' => "Campo obrigatório: {$field}"];
            }
        }
        
        return $this->makeRequest('/customers', 'POST', $customerData);
    }
    
    /**
     * Buscar cliente por ID
     */
    public function getCustomer($customerId) {
        return $this->makeRequest("/customers/{$customerId}");
    }
    
    /**
     * Listar clientes
     */
    public function listCustomers($limit = 10, $offset = 0) {
        return $this->makeRequest("/customers?limit={$limit}&offset={$offset}");
    }
    
    /**
     * Criar cobrança
     */
    public function createPayment($paymentData) {
        $requiredFields = ['customer', 'billingType', 'dueDate', 'value'];
        
        foreach ($requiredFields as $field) {
            if (empty($paymentData[$field])) {
                return ['error' => "Campo obrigatório: {$field}"];
            }
        }
        
        return $this->makeRequest('/payments', 'POST', $paymentData);
    }
    
    /**
     * Consultar cobrança por ID
     */
    public function getPayment($paymentId) {
        return $this->makeRequest("/payments/{$paymentId}");
    }
    
    /**
     * Listar cobranças
     */
    public function listPayments($limit = 10, $offset = 0) {
        return $this->makeRequest("/payments?limit={$limit}&offset={$offset}");
    }
    
    /**
     * Gerar PIX QR Code
     */
    public function getPixQrCode($paymentId) {
        return $this->makeRequest("/payments/{$paymentId}/pixQrCode");
    }
    
    /**
     * Obter linha digitável do boleto
     */
    public function getBankSlipCode($paymentId) {
        return $this->makeRequest("/payments/{$paymentId}/identificationField");
    }
    
    /**
     * Validar webhook
     */
    public function validateWebhook($payload, $asaasSignature) {
        // Implementação básica de validação de webhook
        // Em produção, implemente a validação completa conforme documentação Asaas
        return !empty($payload) && !empty($asaasSignature);
    }
}

/**
 * Funções auxiliares para facilitar o uso
 */

/**
 * Criar cliente simplificado
 */
function createAsaasCustomer($name, $cpfCnpj, $email = null, $phone = null) {
    $asaas = new AsaasAPI();
    
    $customerData = [
        'name' => $name,
        'cpfCnpj' => $cpfCnpj
    ];
    
    if ($email) $customerData['email'] = $email;
    if ($phone) $customerData['phone'] = $phone;
    
    return $asaas->createCustomer($customerData);
}

/**
 * Criar cobrança simplificada
 */
function createAsaasPayment($customerId, $value, $dueDate, $billingType = 'BOLETO', $description = null) {
    $asaas = new AsaasAPI();
    
    $paymentData = [
        'customer' => $customerId,
        'billingType' => $billingType,
        'dueDate' => $dueDate,
        'value' => $value
    ];
    
    if ($description) $paymentData['description'] = $description;
    
    return $asaas->createPayment($paymentData);
}

/**
 * Obter informações completas de uma cobrança (incluindo QR Code PIX se aplicável)
 */
function getCompletePaymentInfo($paymentId) {
    $asaas = new AsaasAPI();
    
    $payment = $asaas->getPayment($paymentId);
    
    if ($payment['success'] && $payment['data']) {
        $paymentInfo = $payment['data'];
        
        // Se for PIX, buscar QR Code
        if ($paymentInfo['billingType'] === 'PIX') {
            $pixQrCode = $asaas->getPixQrCode($paymentId);
            if ($pixQrCode['success']) {
                $paymentInfo['pixQrCode'] = $pixQrCode['data'];
            }
        }
        
        // Se for boleto, buscar linha digitável
        if ($paymentInfo['billingType'] === 'BOLETO') {
            $bankSlip = $asaas->getBankSlipCode($paymentId);
            if ($bankSlip['success']) {
                $paymentInfo['bankSlipCode'] = $bankSlip['data'];
            }
        }
        
        return ['success' => true, 'data' => $paymentInfo];
    }
    
    return $payment;
}
