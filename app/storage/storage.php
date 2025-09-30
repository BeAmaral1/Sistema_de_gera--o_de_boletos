<?php
require_once __DIR__ . '/../../config.php';

/**
 * Classe para gerenciar storage em JSON (simulando banco de dados)
 */
class JsonStorage {
    
    private $storagePath;
    
    public function __construct() {
        $this->storagePath = STORAGE_PATH;
        $this->ensureStorageDirectory();
    }
    
    /**
     * Garantir que o diretório de storage existe
     */
    private function ensureStorageDirectory() {
        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0755, true);
        }
    }
    
    /**
     * Ler dados de um arquivo JSON
     */
    private function readJsonFile($filename) {
        $filepath = $this->storagePath . $filename;
        
        if (!file_exists($filepath)) {
            return [];
        }
        
        $content = file_get_contents($filepath);
        return json_decode($content, true) ?: [];
    }
    
    /**
     * Escrever dados em um arquivo JSON
     */
    private function writeJsonFile($filename, $data) {
        $filepath = $this->storagePath . $filename;
        return file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    
    /**
     * Gerar ID único
     */
    private function generateId() {
        return uniqid('', true);
    }
    
    /**
     * Salvar cliente
     */
    public function saveCustomer($customerData) {
        $customers = $this->readJsonFile('customers.json');
        
        $customer = [
            'id' => $this->generateId(),
            'name' => $customerData['name'],
            'cpfCnpj' => $customerData['cpfCnpj'],
            'email' => $customerData['email'] ?? null,
            'phone' => $customerData['phone'] ?? null,
            'asaas_id' => $customerData['asaas_id'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $customers[] = $customer;
        $this->writeJsonFile('customers.json', $customers);
        
        return $customer;
    }
    
    /**
     * Buscar cliente por ID
     */
    public function getCustomer($id) {
        $customers = $this->readJsonFile('customers.json');
        
        foreach ($customers as $customer) {
            if ($customer['id'] === $id) {
                return $customer;
            }
        }
        
        return null;
    }
    
    /**
     * Buscar cliente por CPF/CNPJ
     */
    public function getCustomerByCpfCnpj($cpfCnpj) {
        $customers = $this->readJsonFile('customers.json');
        
        foreach ($customers as $customer) {
            if ($customer['cpfCnpj'] === $cpfCnpj) {
                return $customer;
            }
        }
        
        return null;
    }
    
    /**
     * Listar todos os clientes
     */
    public function listCustomers() {
        return $this->readJsonFile('customers.json');
    }
    
    /**
     * Atualizar cliente
     */
    public function updateCustomer($id, $customerData) {
        $customers = $this->readJsonFile('customers.json');
        
        foreach ($customers as &$customer) {
            if ($customer['id'] === $id) {
                $customer = array_merge($customer, $customerData);
                $customer['updated_at'] = date('Y-m-d H:i:s');
                $this->writeJsonFile('customers.json', $customers);
                return $customer;
            }
        }
        
        return null;
    }
    
    /**
     * Salvar cobrança
     */
    public function savePayment($paymentData) {
        $payments = $this->readJsonFile('payments.json');
        
        $payment = [
            'id' => $this->generateId(),
            'customer_id' => $paymentData['customer_id'],
            'asaas_payment_id' => $paymentData['asaas_payment_id'] ?? null,
            'billing_type' => $paymentData['billing_type'],
            'value' => $paymentData['value'],
            'due_date' => $paymentData['due_date'],
            'description' => $paymentData['description'] ?? null,
            'status' => $paymentData['status'] ?? 'PENDING',
            'invoice_url' => $paymentData['invoice_url'] ?? null,
            'bank_slip_url' => $paymentData['bank_slip_url'] ?? null,
            'pix_qr_code' => $paymentData['pix_qr_code'] ?? null,
            'pix_copy_paste' => $paymentData['pix_copy_paste'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $payments[] = $payment;
        $this->writeJsonFile('payments.json', $payments);
        
        return $payment;
    }
    
    /**
     * Buscar cobrança por ID
     */
    public function getPayment($id) {
        $payments = $this->readJsonFile('payments.json');
        
        foreach ($payments as $payment) {
            if ($payment['id'] === $id) {
                return $payment;
            }
        }
        
        return null;
    }
    
    /**
     * Buscar cobrança por ID do Asaas
     */
    public function getPaymentByAsaasId($asaasId) {
        $payments = $this->readJsonFile('payments.json');
        
        foreach ($payments as $payment) {
            if ($payment['asaas_payment_id'] === $asaasId) {
                return $payment;
            }
        }
        
        return null;
    }
    
    /**
     * Listar todas as cobranças
     */
    public function listPayments() {
        return $this->readJsonFile('payments.json');
    }
    
    /**
     * Atualizar cobrança
     */
    public function updatePayment($id, $paymentData) {
        $payments = $this->readJsonFile('payments.json');
        
        foreach ($payments as &$payment) {
            if ($payment['id'] === $id) {
                $payment = array_merge($payment, $paymentData);
                $payment['updated_at'] = date('Y-m-d H:i:s');
                $this->writeJsonFile('payments.json', $payments);
                return $payment;
            }
        }
        
        return null;
    }
    
    /**
     * Obter estatísticas do dashboard
     */
    public function getDashboardStats() {
        $customers = $this->listCustomers();
        $payments = $this->listPayments();
        
        $stats = [
            'total_customers' => count($customers),
            'total_payments' => count($payments),
            'total_value' => 0,
            'pending_payments' => 0,
            'confirmed_payments' => 0,
            'overdue_payments' => 0
        ];
        
        foreach ($payments as $payment) {
            $stats['total_value'] += $payment['value'];
            
            switch ($payment['status']) {
                case 'PENDING':
                    $stats['pending_payments']++;
                    break;
                case 'CONFIRMED':
                case 'RECEIVED':
                    $stats['confirmed_payments']++;
                    break;
                case 'OVERDUE':
                    $stats['overdue_payments']++;
                    break;
            }
        }
        
        return $stats;
    }
}
