<?php
require_once '../app/storage/storage.php';

$storage = new JsonStorage();
$stats = $storage->getDashboardStats();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MVP Asaas</title>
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
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cobrancas.php">Cobranças</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h2><i class="fas fa-chart-line me-2"></i>Dashboard</h2>
                <p class="text-muted">Visão geral do sistema</p>
            </div>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="row g-4 mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-responsive">Total Clientes</h6>
                                <h3 class="mb-0 text-responsive-xl"><?= $stats['total_customers'] ?></h3>
                            </div>
                            <div class="d-mobile-none">
                                <i class="fas fa-users fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-responsive">Total Cobranças</h6>
                                <h3 class="mb-0 text-responsive-xl"><?= $stats['total_payments'] ?></h3>
                            </div>
                            <div class="d-mobile-none">
                                <i class="fas fa-file-invoice-dollar fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-responsive">Valor Total</h6>
                                <h3 class="mb-0 text-responsive-xl">R$ <?= number_format($stats['total_value'], 2, ',', '.') ?></h3>
                            </div>
                            <div class="d-mobile-none">
                                <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-responsive">Pendentes</h6>
                                <h3 class="mb-0 text-responsive-xl"><?= $stats['pending_payments'] ?></h3>
                            </div>
                            <div class="d-mobile-none">
                                <i class="fas fa-clock fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status das Cobranças -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Status das Cobranças</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-warning"><?= $stats['pending_payments'] ?></h4>
                                    <small class="text-muted">Pendentes</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-success"><?= $stats['confirmed_payments'] ?></h4>
                                    <small class="text-muted">Confirmadas</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <h4 class="text-danger"><?= $stats['overdue_payments'] ?></h4>
                                <small class="text-muted">Vencidas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Ações Rápidas</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="clientes.php" class="btn btn-outline-primary">
                                <i class="fas fa-user-plus me-2"></i>Novo Cliente
                            </a>
                            <a href="cobrancas.php" class="btn btn-outline-success">
                                <i class="fas fa-plus me-2"></i>Nova Cobrança
                            </a>
                            <button class="btn btn-outline-info" onclick="refreshStats()">
                                <i class="fas fa-sync-alt me-2"></i>Atualizar Dados
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Últimas Atividades -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Últimas Cobranças</h5>
                    </div>
                    <div class="card-body">
                        <div id="recent-payments">
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Carregando...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/app.js"></script>
    <script>
        // Carregar últimas cobranças via AJAX
        function loadRecentPayments() {
            fetch('api/get_recent_payments.php')
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('recent-payments');
                    
                    if (data.success && data.payments.length > 0) {
                        let html = '<div class="table-responsive"><table class="table table-hover">';
                        html += '<thead><tr><th>Cliente</th><th>Valor</th><th>Vencimento</th><th>Status</th><th>Tipo</th></tr></thead><tbody>';
                        
                        data.payments.forEach(payment => {
                            const statusClass = getStatusClass(payment.status);
                            const statusText = getStatusText(payment.status);
                            
                            html += `<tr>
                                <td data-label="Cliente">${payment.customer_name || 'N/A'}</td>
                                <td data-label="Valor">R$ ${parseFloat(payment.value).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</td>
                                <td data-label="Vencimento">${formatDate(payment.due_date)}</td>
                                <td data-label="Status"><span class="badge ${statusClass}">${statusText}</span></td>
                                <td data-label="Tipo">${payment.billing_type}</td>
                            </tr>`;
                        });
                        
                        html += '</tbody></table></div>';
                        container.innerHTML = html;
                    } else {
                        container.innerHTML = '<p class="text-muted text-center">Nenhuma cobrança encontrada.</p>';
                    }
                })
                .catch(error => {
                    console.error('Erro ao carregar cobranças:', error);
                    document.getElementById('recent-payments').innerHTML = 
                        '<p class="text-danger text-center">Erro ao carregar dados.</p>';
                });
        }

        function getStatusClass(status) {
            const classes = {
                'PENDING': 'bg-warning',
                'CONFIRMED': 'bg-success',
                'RECEIVED': 'bg-success',
                'OVERDUE': 'bg-danger'
            };
            return classes[status] || 'bg-secondary';
        }

        function getStatusText(status) {
            const texts = {
                'PENDING': 'Pendente',
                'CONFIRMED': 'Confirmado',
                'RECEIVED': 'Recebido',
                'OVERDUE': 'Vencido'
            };
            return texts[status] || status;
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('pt-BR');
        }

        function refreshStats() {
            location.reload();
        }

        // Carregar dados ao inicializar
        document.addEventListener('DOMContentLoaded', loadRecentPayments);
    </script>
</body>
</html>
