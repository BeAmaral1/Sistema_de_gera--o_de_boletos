<?php
require_once '../app/storage/storage.php';
require_once '../app/asaas.php';

$storage = new JsonStorage();
$message = '';
$messageType = '';

// Processar formulário de criação de cobrança
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_payment') {
    $customerId = $_POST['customer_id'] ?? '';
    $value = floatval($_POST['value'] ?? 0);
    $dueDate = $_POST['due_date'] ?? '';
    $billingType = $_POST['billing_type'] ?? 'BOLETO';
    $description = trim($_POST['description'] ?? '');
    
    if (empty($customerId) || $value <= 0 || empty($dueDate)) {
        $message = 'Cliente, valor e data de vencimento são obrigatórios.';
        $messageType = 'danger';
    } else {
        $customer = $storage->getCustomer($customerId);
        if (!$customer) {
            $message = 'Cliente não encontrado.';
            $messageType = 'danger';
        } else {
            // Criar cobrança no Asaas
            $asaasCustomerId = $customer['asaas_id'];
            if (!$asaasCustomerId) {
                $message = 'Cliente não está sincronizado com o Asaas. Sincronize primeiro.';
                $messageType = 'warning';
            } else {
                $asaasResponse = createAsaasPayment($asaasCustomerId, $value, $dueDate, $billingType, $description);
                
                $paymentData = [
                    'customer_id' => $customerId,
                    'billing_type' => $billingType,
                    'value' => $value,
                    'due_date' => $dueDate,
                    'description' => $description,
                    'status' => 'PENDING'
                ];
                
                if ($asaasResponse['success'] && isset($asaasResponse['data']['id'])) {
                    $paymentInfo = $asaasResponse['data'];
                    $paymentData['asaas_payment_id'] = $paymentInfo['id'];
                    $paymentData['status'] = $paymentInfo['status'];
                    $paymentData['invoice_url'] = $paymentInfo['invoiceUrl'] ?? null;
                    $paymentData['bank_slip_url'] = $paymentInfo['bankSlipUrl'] ?? null;
                    
                    $message = 'Cobrança criada com sucesso!';
                    $messageType = 'success';
                } else {
                    $message = 'Erro ao criar cobrança no Asaas: ' . 
                              ($asaasResponse['error'] ?? 'Erro desconhecido');
                    $messageType = 'danger';
                }
                
                $storage->savePayment($paymentData);
            }
        }
    }
}

$customers = $storage->listCustomers();
$payments = $storage->listPayments();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cobranças - MVP Asaas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-credit-card me-2"></i>MVP Asaas
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="cobrancas.php">Cobranças</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if ($message): ?>
        <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Nova Cobrança</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="paymentForm">
                            <input type="hidden" name="action" value="create_payment">
                            
                            <div class="mb-3">
                                <label for="customer_id" class="form-label">Cliente *</label>
                                <select class="form-select" id="customer_id" name="customer_id" required>
                                    <option value="">Selecione um cliente</option>
                                    <?php foreach ($customers as $customer): ?>
                                        <?php if ($customer['asaas_id']): ?>
                                        <option value="<?= $customer['id'] ?>">
                                            <?= htmlspecialchars($customer['name']) ?> 
                                            (<?= htmlspecialchars($customer['cpfCnpj']) ?>)
                                        </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Apenas clientes sincronizados com Asaas</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="value" class="form-label">Valor *</label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" class="form-control" id="value" name="value" 
                                           step="0.01" min="0.01" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="due_date" class="form-label">Data de Vencimento *</label>
                                <input type="date" class="form-control" id="due_date" name="due_date" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="billing_type" class="form-label">Tipo de Cobrança *</label>
                                <select class="form-select" id="billing_type" name="billing_type" required>
                                    <option value="BOLETO">Boleto Bancário</option>
                                    <option value="PIX">PIX</option>
                                    <option value="CREDIT_CARD">Cartão de Crédito</option>
                                    <option value="DEBIT_CARD">Cartão de Débito</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Descrição</label>
                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-file-invoice-dollar me-2"></i>Criar Cobrança
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Cobranças</h5>
                        <span class="badge bg-success"><?= count($payments) ?> cobrança(s)</span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($payments)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Nenhuma cobrança criada ainda.</p>
                            <p class="text-muted">Use o formulário ao lado para criar a primeira cobrança.</p>
                        </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Valor</th>
                                        <th>Vencimento</th>
                                        <th>Tipo</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_reverse($payments) as $payment): ?>
                                    <?php 
                                    $customer = $storage->getCustomer($payment['customer_id']);
                                    $customerName = $customer ? $customer['name'] : 'Cliente não encontrado';
                                    ?>
                                    <tr>
                                        <td data-label="Cliente">
                                            <strong><?= htmlspecialchars($customerName) ?></strong>
                                        </td>
                                        <td data-label="Valor">
                                            <strong>R$ <?= number_format($payment['value'], 2, ',', '.') ?></strong>
                                        </td>
                                        <td data-label="Vencimento">
                                            <?= date('d/m/Y', strtotime($payment['due_date'])) ?>
                                        </td>
                                        <td data-label="Tipo">
                                            <span class="badge bg-info"><?= $payment['billing_type'] ?></span>
                                        </td>
                                        <td data-label="Status">
                                            <?php
                                            $statusClass = 'secondary';
                                            $statusText = $payment['status'];
                                            
                                            switch ($payment['status']) {
                                                case 'PENDING':
                                                    $statusClass = 'warning';
                                                    $statusText = 'Pendente';
                                                    break;
                                                case 'CONFIRMED':
                                                case 'RECEIVED':
                                                    $statusClass = 'success';
                                                    $statusText = 'Confirmado';
                                                    break;
                                                case 'OVERDUE':
                                                    $statusClass = 'danger';
                                                    $statusText = 'Vencido';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?= $statusClass ?>"><?= $statusText ?></span>
                                        </td>
                                        <td data-label="Ações">
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-info" 
                                                        onclick="viewPayment('<?= $payment['id'] ?>')"
                                                        title="Ver detalhes">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($payment['asaas_payment_id']): ?>
                                                <button class="btn btn-outline-success" 
                                                        onclick="checkPaymentStatus('<?= $payment['asaas_payment_id'] ?>')"
                                                        title="Atualizar status">
                                                    <i class="fas fa-sync"></i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para detalhes da cobrança -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalhes da Cobrança</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="paymentDetails">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Carregando...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/app.js"></script>
    <script>
        // Definir data mínima como hoje
        document.getElementById('due_date').min = new Date().toISOString().split('T')[0];

        function viewPayment(paymentId) {
            fetch(`api/get_payment.php?id=${paymentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const payment = data.payment;
                        let html = `
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Cliente:</strong></div>
                                <div class="col-sm-8">${payment.customer_name || 'N/A'}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Valor:</strong></div>
                                <div class="col-sm-8">R$ ${parseFloat(payment.value).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Vencimento:</strong></div>
                                <div class="col-sm-8">${new Date(payment.due_date).toLocaleDateString('pt-BR')}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Tipo:</strong></div>
                                <div class="col-sm-8"><span class="badge bg-info">${payment.billing_type}</span></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Status:</strong></div>
                                <div class="col-sm-8"><span class="badge bg-warning">${payment.status}</span></div>
                            </div>
                        `;

                        if (payment.description) {
                            html += `
                                <div class="row mb-3">
                                    <div class="col-sm-4"><strong>Descrição:</strong></div>
                                    <div class="col-sm-8">${payment.description}</div>
                                </div>
                            `;
                        }

                        if (payment.asaas_payment_id) {
                            html += `
                                <div class="row mb-3">
                                    <div class="col-sm-4"><strong>ID Asaas:</strong></div>
                                    <div class="col-sm-8"><code>${payment.asaas_payment_id}</code></div>
                                </div>
                            `;
                        }

                        if (payment.invoice_url) {
                            html += `
                                <div class="row mb-3">
                                    <div class="col-sm-4"><strong>Fatura:</strong></div>
                                    <div class="col-sm-8">
                                        <a href="${payment.invoice_url}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt me-1"></i>Ver Fatura
                                        </a>
                                    </div>
                                </div>
                            `;
                        }

                        if (payment.bank_slip_url) {
                            html += `
                                <div class="row mb-3">
                                    <div class="col-sm-4"><strong>Boleto:</strong></div>
                                    <div class="col-sm-8">
                                        <a href="${payment.bank_slip_url}" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-download me-1"></i>Baixar Boleto
                                        </a>
                                    </div>
                                </div>
                            `;
                        }

                        // Buscar informações adicionais do PIX se necessário
                        if (payment.billing_type === 'PIX' && payment.asaas_payment_id) {
                            html += `
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <button class="btn btn-outline-info" onclick="loadPixInfo('${payment.asaas_payment_id}')">
                                            <i class="fas fa-qrcode me-1"></i>Carregar QR Code PIX
                                        </button>
                                    </div>
                                </div>
                                <div id="pixInfo"></div>
                            `;
                        }

                        html += `
                            <div class="row">
                                <div class="col-sm-4"><strong>Criado em:</strong></div>
                                <div class="col-sm-8">${new Date(payment.created_at).toLocaleString('pt-BR')}</div>
                            </div>
                        `;

                        document.getElementById('paymentDetails').innerHTML = html;
                    } else {
                        document.getElementById('paymentDetails').innerHTML = 
                            '<p class="text-danger">Erro ao carregar dados da cobrança.</p>';
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    document.getElementById('paymentDetails').innerHTML = 
                        '<p class="text-danger">Erro ao carregar dados da cobrança.</p>';
                });

            new bootstrap.Modal(document.getElementById('paymentModal')).show();
        }

        function loadPixInfo(asaasPaymentId) {
            fetch(`api/get_pix_info.php?payment_id=${asaasPaymentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.pixInfo) {
                        const pixInfo = data.pixInfo;
                        let html = '<div class="card mt-3"><div class="card-header"><h6>Informações PIX</h6></div><div class="card-body">';
                        
                        if (pixInfo.qrCode) {
                            html += `
                                <div class="text-center mb-3">
                                    <img src="data:image/png;base64,${pixInfo.qrCode.encodedImage}" 
                                         alt="QR Code PIX" class="img-fluid" style="max-width: 200px;">
                                </div>
                            `;
                        }
                        
                        if (pixInfo.payload) {
                            html += `
                                <div class="mb-3">
                                    <label class="form-label"><strong>Código PIX (Copia e Cola):</strong></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" value="${pixInfo.payload}" readonly id="pixPayload">
                                        <button class="btn btn-outline-secondary" onclick="copyToClipboard('pixPayload')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            `;
                        }
                        
                        html += '</div></div>';
                        document.getElementById('pixInfo').innerHTML = html;
                    } else {
                        document.getElementById('pixInfo').innerHTML = 
                            '<div class="alert alert-warning">Não foi possível carregar as informações do PIX.</div>';
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    document.getElementById('pixInfo').innerHTML = 
                        '<div class="alert alert-danger">Erro ao carregar informações do PIX.</div>';
                });
        }

        function copyToClipboard(elementId) {
            const element = document.getElementById(elementId);
            element.select();
            document.execCommand('copy');
            
            // Feedback visual
            const button = element.nextElementSibling;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => {
                button.innerHTML = originalText;
            }, 2000);
        }

        function checkPaymentStatus(asaasPaymentId) {
            if (confirm('Deseja verificar o status atual desta cobrança no Asaas?')) {
                fetch(`api/check_payment_status.php?payment_id=${asaasPaymentId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(`Status atualizado: ${data.status}`);
                            location.reload();
                        } else {
                            alert('Erro ao verificar status: ' + (data.error || 'Erro desconhecido'));
                        }
                    })
                    .catch(error => {
                        console.error('Erro:', error);
                        alert('Erro ao verificar status da cobrança.');
                    });
            }
        }
    </script>
</body>
</html>
