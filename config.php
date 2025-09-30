<?php
/**
 * Configurações do MVP Asaas
 */

// Configurações da API Asaas
define('ASAAS_API_KEY', '{{SUA_CHAVE_ASAAS}}');
define('ASAAS_BASE_URL', 'https://sandbox.asaas.com/api/v3'); // Use https://www.asaas.com/api/v3 para produção

// Configurações do sistema
define('APP_NAME', 'MVP Asaas Integration');
define('APP_VERSION', '1.0.0');

// Configurações de storage
define('STORAGE_PATH', __DIR__ . '/app/storage/');

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Headers para requisições
function getAsaasHeaders() {
    return [
        'Content-Type: application/json',
        'access_token: ' . ASAAS_API_KEY
    ];
}

// Função para debug
function debug($data) {
    if (php_sapi_name() === 'cli') {
        print_r($data);
    } else {
        echo '<pre>' . print_r($data, true) . '</pre>';
    }
}
