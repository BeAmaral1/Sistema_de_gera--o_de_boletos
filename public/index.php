<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVP Asaas Integration</title>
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
                        <a class="nav-link active" href="index.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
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
            <div class="col-md-8 mx-auto">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-rocket me-2"></i>MVP Asaas Integration
                        </h4>
                    </div>
                    <div class="card-body">
                        <p class="lead">Sistema simples para testar integração com a API do Asaas.</p>
                        
                        <div class="row g-3">
                            <div class="col-lg-6 col-md-12">
                                <div class="card h-100 border-primary">
                                    <div class="card-body text-center p-responsive">
                                        <i class="fas fa-users fa-3x text-primary mb-3 d-mobile-none"></i>
                                        <h5 class="text-responsive-lg">Gerenciar Clientes</h5>
                                        <p class="text-muted text-responsive">Cadastre e gerencie clientes localmente e no Asaas.</p>
                                        <a href="clientes.php" class="btn btn-primary">
                                            <i class="fas fa-arrow-right me-1"></i>Acessar
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6 col-md-12">
                                <div class="card h-100 border-success">
                                    <div class="card-body text-center p-responsive">
                                        <i class="fas fa-file-invoice-dollar fa-3x text-success mb-3 d-mobile-none"></i>
                                        <h5 class="text-responsive-lg">Criar Cobranças</h5>
                                        <p class="text-muted text-responsive">Gere boletos e PIX através da API do Asaas.</p>
                                        <a href="cobrancas.php" class="btn btn-success">
                                            <i class="fas fa-arrow-right me-1"></i>Acessar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card border-info">
                                    <div class="card-body text-center p-responsive">
                                        <i class="fas fa-chart-line fa-3x text-info mb-3 d-mobile-none"></i>
                                        <h5 class="text-responsive-lg">Dashboard</h5>
                                        <p class="text-muted text-responsive">Visualize estatísticas e resumo das operações.</p>
                                        <a href="dashboard.php" class="btn btn-info">
                                            <i class="fas fa-chart-bar me-1"></i>Ver Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-4 shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>Configuração Necessária
                        </h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Antes de usar o sistema:</strong></p>
                        <ol>
                            <li>Edite o arquivo <code>config.php</code></li>
                            <li>Substitua <code>{{SUA_CHAVE_ASAAS}}</code> pela sua API Key do Asaas</li>
                            <li>Para testes, use o ambiente sandbox</li>
                            <li>Para produção, altere a URL base para <code>https://www.asaas.com/api/v3</code></li>
                        </ol>
                        
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Dica:</strong> Este MVP não usa banco de dados. Os dados são salvos em arquivos JSON na pasta <code>app/storage/</code>.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-light mt-5 py-4">
        <div class="container text-center">
            <p class="text-muted mb-0">MVP Asaas Integration v1.0.0 - Sistema de teste para integração com API Asaas</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/app.js"></script>
</body>
</html>
