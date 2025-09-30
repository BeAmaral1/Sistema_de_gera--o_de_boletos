<?php
require_once '../app/storage/storage.php';
require_once '../app/asaas.php';

$storage = new JsonStorage();
$message = '';
$messageType = '';

// Processar formulário de cadastro
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_customer') {
    $name = trim($_POST['name'] ?? '');
    $cpfCnpj = preg_replace('/[^0-9]/', '', $_POST['cpfCnpj'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($name) || empty($cpfCnpj)) {
        $message = 'Nome e CPF/CNPJ são obrigatórios.';
        $messageType = 'danger';
    } else {
        // Verificar se cliente já existe
        $existingCustomer = $storage->getCustomerByCpfCnpj($cpfCnpj);
        if ($existingCustomer) {
            $message = 'Cliente com este CPF/CNPJ já existe.';
            $messageType = 'warning';
        } else {
            // Criar cliente no Asaas
            $asaasResponse = createAsaasCustomer($name, $cpfCnpj, $email ?: null, $phone ?: null);
            
            $customerData = [
                'name' => $name,
                'cpfCnpj' => $cpfCnpj,
                'email' => $email,
                'phone' => $phone,
                'asaas_id' => null
            ];
            
            if ($asaasResponse['success'] && isset($asaasResponse['data']['id'])) {
                $customerData['asaas_id'] = $asaasResponse['data']['id'];
                $message = 'Cliente criado com sucesso no Asaas e salvo localmente!';
                $messageType = 'success';
            } else {
                $message = 'Cliente salvo localmente, mas houve erro ao criar no Asaas: ' . 
                          ($asaasResponse['error'] ?? 'Erro desconhecido');
                $messageType = 'warning';
            }
            
            $storage->saveCustomer($customerData);
        }
    }
}

$customers = $storage->listCustomers();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - MVP Asaas</title>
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
                        <a class="nav-link active" href="clientes.php">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cobrancas.php">Cobranças</a>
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
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Novo Cliente</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="customerForm">
                            <input type="hidden" name="action" value="create_customer">
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nome *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="cpfCnpj" class="form-label">CPF/CNPJ *</label>
                                <input type="text" class="form-control" id="cpfCnpj" name="cpfCnpj" required>
                                <div class="form-text">Apenas números</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Telefone</label>
                                <input type="text" class="form-control" id="phone" name="phone">
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-2"></i>Cadastrar Cliente
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Clientes Cadastrados</h5>
                        <span class="badge bg-primary"><?= count($customers) ?> cliente(s)</span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($customers)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Nenhum cliente cadastrado ainda.</p>
                            <p class="text-muted">Use o formulário ao lado para cadastrar o primeiro cliente.</p>
                        </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nome</th>
                                        <th>CPF/CNPJ</th>
                                        <th>E-mail</th>
                                        <th>Status Asaas</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($customers as $customer): ?>
                                    <tr>
                                        <td data-label="Nome">
                                            <strong><?= htmlspecialchars($customer['name']) ?></strong>
                                        </td>
                                        <td data-label="CPF/CNPJ">
                                            <code><?= htmlspecialchars($customer['cpfCnpj']) ?></code>
                                        </td>
                                        <td data-label="E-mail">
                                            <?= htmlspecialchars($customer['email'] ?: '-') ?>
                                        </td>
                                        <td data-label="Status Asaas">
                                            <?php if ($customer['asaas_id']): ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Sincronizado
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Local apenas
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Ações">
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-info" 
                                                        onclick="viewCustomer('<?= $customer['id'] ?>')"
                                                        title="Ver detalhes">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if (!$customer['asaas_id']): ?>
                                                <button class="btn btn-outline-success" 
                                                        onclick="syncToAsaas('<?= $customer['id'] ?>')"
                                                        title="Sincronizar com Asaas">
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

    <!-- Modal para detalhes do cliente -->
    <div class="modal fade" id="customerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalhes do Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="customerDetails">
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
        // Máscara para CPF/CNPJ
        document.getElementById('cpfCnpj').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length <= 11) {
                // CPF: 000.000.000-00
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            } else {
                // CNPJ: 00.000.000/0000-00
                value = value.replace(/^(\d{2})(\d)/, '$1.$2');
                value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
                value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
                value = value.replace(/(\d{4})(\d)/, '$1-$2');
            }
            
            e.target.value = value;
        });

        // Máscara para telefone
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length <= 10) {
                // Telefone fixo: (00) 0000-0000
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{4})(\d)/, '$1-$2');
            } else {
                // Celular: (00) 00000-0000
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{5})(\d)/, '$1-$2');
            }
            
            e.target.value = value;
        });

        function viewCustomer(customerId) {
            fetch(`api/get_customer.php?id=${customerId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const customer = data.customer;
                        const html = `
                            <div class="row">
                                <div class="col-sm-4"><strong>Nome:</strong></div>
                                <div class="col-sm-8">${customer.name}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>CPF/CNPJ:</strong></div>
                                <div class="col-sm-8"><code>${customer.cpfCnpj}</code></div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>E-mail:</strong></div>
                                <div class="col-sm-8">${customer.email || 'Não informado'}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Telefone:</strong></div>
                                <div class="col-sm-8">${customer.phone || 'Não informado'}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>ID Asaas:</strong></div>
                                <div class="col-sm-8">${customer.asaas_id || 'Não sincronizado'}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Cadastrado em:</strong></div>
                                <div class="col-sm-8">${new Date(customer.created_at).toLocaleString('pt-BR')}</div>
                            </div>
                        `;
                        document.getElementById('customerDetails').innerHTML = html;
                    } else {
                        document.getElementById('customerDetails').innerHTML = 
                            '<p class="text-danger">Erro ao carregar dados do cliente.</p>';
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    document.getElementById('customerDetails').innerHTML = 
                        '<p class="text-danger">Erro ao carregar dados do cliente.</p>';
                });

            new bootstrap.Modal(document.getElementById('customerModal')).show();
        }

        function syncToAsaas(customerId) {
            if (confirm('Deseja sincronizar este cliente com o Asaas?')) {
                // Implementar sincronização
                alert('Funcionalidade em desenvolvimento');
            }
        }
    </script>
</body>
</html>
