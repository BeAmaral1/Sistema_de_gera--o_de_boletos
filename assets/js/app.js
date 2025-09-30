/**
 * MVP Asaas Integration - JavaScript Principal
 */

// Configurações globais
const APP_CONFIG = {
    apiBaseUrl: window.location.origin + '/api/',
    loadingClass: 'loading',
    fadeInClass: 'fade-in'
};

// Utilitários gerais
const Utils = {
    /**
     * Formatar valor monetário
     */
    formatCurrency: function(value) {
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);
    },

    /**
     * Formatar data
     */
    formatDate: function(dateString) {
        return new Date(dateString).toLocaleDateString('pt-BR');
    },

    /**
     * Formatar data e hora
     */
    formatDateTime: function(dateString) {
        return new Date(dateString).toLocaleString('pt-BR');
    },

    /**
     * Validar CPF
     */
    validateCPF: function(cpf) {
        cpf = cpf.replace(/[^\d]+/g, '');
        if (cpf.length !== 11 || !!cpf.match(/(\d)\1{10}/)) return false;
        
        let sum = 0;
        let remainder;
        
        for (let i = 1; i <= 9; i++) {
            sum += parseInt(cpf.substring(i - 1, i)) * (11 - i);
        }
        
        remainder = (sum * 10) % 11;
        if ((remainder === 10) || (remainder === 11)) remainder = 0;
        if (remainder !== parseInt(cpf.substring(9, 10))) return false;
        
        sum = 0;
        for (let i = 1; i <= 10; i++) {
            sum += parseInt(cpf.substring(i - 1, i)) * (12 - i);
        }
        
        remainder = (sum * 10) % 11;
        if ((remainder === 10) || (remainder === 11)) remainder = 0;
        if (remainder !== parseInt(cpf.substring(10, 11))) return false;
        
        return true;
    },

    /**
     * Validar CNPJ
     */
    validateCNPJ: function(cnpj) {
        cnpj = cnpj.replace(/[^\d]+/g, '');
        if (cnpj.length !== 14) return false;
        
        // Elimina CNPJs inválidos conhecidos
        if (cnpj === "00000000000000" || 
            cnpj === "11111111111111" || 
            cnpj === "22222222222222" || 
            cnpj === "33333333333333" || 
            cnpj === "44444444444444" || 
            cnpj === "55555555555555" || 
            cnpj === "66666666666666" || 
            cnpj === "77777777777777" || 
            cnpj === "88888888888888" || 
            cnpj === "99999999999999") {
            return false;
        }
        
        // Valida DVs
        let length = cnpj.length - 2;
        let numbers = cnpj.substring(0, length);
        let digits = cnpj.substring(length);
        let sum = 0;
        let pos = length - 7;
        
        for (let i = length; i >= 1; i--) {
            sum += numbers.charAt(length - i) * pos--;
            if (pos < 2) pos = 9;
        }
        
        let result = sum % 11 < 2 ? 0 : 11 - sum % 11;
        if (result !== parseInt(digits.charAt(0))) return false;
        
        length = length + 1;
        numbers = cnpj.substring(0, length);
        sum = 0;
        pos = length - 7;
        
        for (let i = length; i >= 1; i--) {
            sum += numbers.charAt(length - i) * pos--;
            if (pos < 2) pos = 9;
        }
        
        result = sum % 11 < 2 ? 0 : 11 - sum % 11;
        if (result !== parseInt(digits.charAt(1))) return false;
        
        return true;
    },

    /**
     * Validar CPF ou CNPJ
     */
    validateCpfCnpj: function(value) {
        const cleanValue = value.replace(/[^\d]+/g, '');
        
        if (cleanValue.length === 11) {
            return this.validateCPF(cleanValue);
        } else if (cleanValue.length === 14) {
            return this.validateCNPJ(cleanValue);
        }
        
        return false;
    },

    /**
     * Mostrar loading em elemento
     */
    showLoading: function(element) {
        if (typeof element === 'string') {
            element = document.getElementById(element);
        }
        if (element) {
            element.classList.add(APP_CONFIG.loadingClass);
        }
    },

    /**
     * Esconder loading de elemento
     */
    hideLoading: function(element) {
        if (typeof element === 'string') {
            element = document.getElementById(element);
        }
        if (element) {
            element.classList.remove(APP_CONFIG.loadingClass);
        }
    },

    /**
     * Copiar texto para clipboard
     */
    copyToClipboard: function(text) {
        if (navigator.clipboard) {
            return navigator.clipboard.writeText(text);
        } else {
            // Fallback para navegadores mais antigos
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try {
                document.execCommand('copy');
                document.body.removeChild(textArea);
                return Promise.resolve();
            } catch (err) {
                document.body.removeChild(textArea);
                return Promise.reject(err);
            }
        }
    }
};

// Sistema de notificações
const Notifications = {
    /**
     * Mostrar notificação toast
     */
    show: function(message, type = 'info', duration = 5000) {
        // Criar container se não existir
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'position-fixed top-0 end-0 p-3';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
        }

        // Criar toast
        const toastId = 'toast-' + Date.now();
        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;

        container.appendChild(toast);

        // Inicializar e mostrar toast
        const bsToast = new bootstrap.Toast(toast, {
            autohide: true,
            delay: duration
        });
        
        bsToast.show();

        // Remover toast após esconder
        toast.addEventListener('hidden.bs.toast', function() {
            container.removeChild(toast);
        });
    },

    success: function(message, duration = 5000) {
        this.show(message, 'success', duration);
    },

    error: function(message, duration = 7000) {
        this.show(message, 'danger', duration);
    },

    warning: function(message, duration = 6000) {
        this.show(message, 'warning', duration);
    },

    info: function(message, duration = 5000) {
        this.show(message, 'info', duration);
    }
};

// Sistema de requisições AJAX
const API = {
    /**
     * Fazer requisição GET
     */
    get: function(url, options = {}) {
        return this.request(url, { ...options, method: 'GET' });
    },

    /**
     * Fazer requisição POST
     */
    post: function(url, data, options = {}) {
        return this.request(url, { 
            ...options, 
            method: 'POST',
            body: JSON.stringify(data),
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            }
        });
    },

    /**
     * Fazer requisição genérica
     */
    request: function(url, options = {}) {
        // Adicionar base URL se necessário
        if (!url.startsWith('http')) {
            url = APP_CONFIG.apiBaseUrl + url;
        }

        return fetch(url, {
            credentials: 'same-origin',
            ...options
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .catch(error => {
            console.error('API Error:', error);
            Notifications.error('Erro na comunicação com o servidor: ' + error.message);
            throw error;
        });
    }
};

// Máscaras de input
const Masks = {
    /**
     * Aplicar máscara de CPF/CNPJ
     */
    cpfCnpj: function(input) {
        input.addEventListener('input', function(e) {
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
    },

    /**
     * Aplicar máscara de telefone
     */
    phone: function(input) {
        input.addEventListener('input', function(e) {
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
    },

    /**
     * Aplicar máscara de CEP
     */
    cep: function(input) {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/^(\d{5})(\d)/, '$1-$2');
            e.target.value = value;
        });
    },

    /**
     * Aplicar máscara de moeda
     */
    currency: function(input) {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = (value / 100).toFixed(2) + '';
            value = value.replace(".", ",");
            value = value.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            e.target.value = 'R$ ' + value;
        });
    }
};

// Validação de formulários
const FormValidation = {
    /**
     * Validar formulário
     */
    validate: function(form) {
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });

        return isValid;
    },

    /**
     * Validar campo individual
     */
    validateField: function(field) {
        const value = field.value.trim();
        let isValid = true;
        let message = '';

        // Remover classes de validação anteriores
        field.classList.remove('is-valid', 'is-invalid');

        // Verificar se campo obrigatório está preenchido
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            message = 'Este campo é obrigatório';
        }

        // Validações específicas por tipo
        if (value && field.type === 'email') {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                message = 'E-mail inválido';
            }
        }

        if (value && field.name === 'cpfCnpj') {
            if (!Utils.validateCpfCnpj(value)) {
                isValid = false;
                message = 'CPF/CNPJ inválido';
            }
        }

        // Aplicar classes de validação
        field.classList.add(isValid ? 'is-valid' : 'is-invalid');

        // Mostrar/esconder mensagem de erro
        let feedback = field.parentNode.querySelector('.invalid-feedback');
        if (!feedback && !isValid) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            field.parentNode.appendChild(feedback);
        }

        if (feedback) {
            feedback.textContent = message;
            feedback.style.display = isValid ? 'none' : 'block';
        }

        return isValid;
    },

    /**
     * Inicializar validação em tempo real
     */
    initRealTimeValidation: function(form) {
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('blur', () => {
                this.validateField(input);
            });

            input.addEventListener('input', () => {
                // Remover estado de erro ao digitar
                if (input.classList.contains('is-invalid')) {
                    input.classList.remove('is-invalid');
                    const feedback = input.parentNode.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.style.display = 'none';
                    }
                }
            });
        });
    }
};

// Inicialização quando DOM estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    // Aplicar máscaras automaticamente
    const cpfCnpjInputs = document.querySelectorAll('input[name="cpfCnpj"]');
    cpfCnpjInputs.forEach(input => Masks.cpfCnpj(input));

    const phoneInputs = document.querySelectorAll('input[name="phone"]');
    phoneInputs.forEach(input => Masks.phone(input));

    const cepInputs = document.querySelectorAll('input[name="cep"]');
    cepInputs.forEach(input => Masks.cep(input));

    // Inicializar validação em formulários
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        FormValidation.initRealTimeValidation(form);
        
        form.addEventListener('submit', function(e) {
            if (!FormValidation.validate(form)) {
                e.preventDefault();
                Notifications.error('Por favor, corrija os erros no formulário');
            }
        });
    });

    // Adicionar animação fade-in aos cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add(APP_CONFIG.fadeInClass);
        }, index * 100);
    });

    // Inicializar tooltips do Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Lazy loading para imagens
    const images = document.querySelectorAll('img[loading="lazy"]');
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback para navegadores sem IntersectionObserver
        images.forEach(img => img.classList.add('loaded'));
    }

    // Otimização para dispositivos touch
    if ('ontouchstart' in window) {
        document.body.classList.add('touch-device');
    }

    // Detectar orientação em dispositivos móveis
    function handleOrientationChange() {
        // Força recálculo do viewport height em mobile
        const vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }

    window.addEventListener('orientationchange', handleOrientationChange);
    window.addEventListener('resize', handleOrientationChange);
    handleOrientationChange(); // Executar na inicialização
});

// Exportar para uso global
window.Utils = Utils;
window.Notifications = Notifications;
window.API = API;
window.Masks = Masks;
window.FormValidation = FormValidation;
