// ===== UTILITÁRIOS =====
const Utils = {
    // Formatar data
    formatDate(date) {
        if (typeof date === 'string') {
            date = new Date(date);
        }
        return new Intl.DateTimeFormat('pt-BR', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        }).format(date);
    },

    // Formatar moeda
    formatCurrency(value) {
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);
    },

    // Formatar número
    formatNumber(value, decimals = 2) {
        return parseFloat(value).toFixed(decimals);
    },

    // Sanitizar HTML
    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    },

    // Validar email
    validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },

    // Validar CPF
    validateCPF(cpf) {
        cpf = cpf.replace(/\D/g, '');
        if (cpf.length !== 11) return false;
        if (/^(\d)\1{10}$/.test(cpf)) return false;
        
        let sum = 0;
        let remainder;
        
        for (let i = 1; i <= 9; i++) {
            sum += parseInt(cpf.substring(i - 1, i)) * (11 - i);
        }
        
        remainder = (sum * 10) % 11;
        if (remainder === 10 || remainder === 11) remainder = 0;
        if (remainder !== parseInt(cpf.substring(9, 10))) return false;
        
        sum = 0;
        for (let i = 1; i <= 10; i++) {
            sum += parseInt(cpf.substring(i - 1, i)) * (12 - i);
        }
        
        remainder = (sum * 10) % 11;
        if (remainder === 10 || remainder === 11) remainder = 0;
        if (remainder !== parseInt(cpf.substring(10, 11))) return false;
        
        return true;
    }
};

// ===== NOTIFICAÇÕES =====
const Toast = {
    show(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, duration);
    },

    success(message) {
        this.show(message, 'success');
    },

    error(message) {
        this.show(message, 'danger');
    },

    warning(message) {
        this.show(message, 'warning');
    },

    info(message) {
        this.show(message, 'info');
    }
};

// ===== REQUISIÇÕES AJAX =====
const API = {
    async request(url, options = {}) {
        try {
            const response = await fetch(url, {
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                },
                ...options
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Erro na requisição');
            }

            return data;
        } catch (error) {
            console.error('Erro na requisição:', error);
            Toast.error(error.message || 'Erro ao processar requisição');
            throw error;
        }
    },

    get(url) {
        return this.request(url);
    },

    post(url, data) {
        return this.request(url, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    },

    put(url, data) {
        return this.request(url, {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    },

    delete(url) {
        return this.request(url, {
            method: 'DELETE'
        });
    }
};

// ===== ATUALIZAR DATA/HORA =====
function updateDateTime() {
    const dateTimeElement = document.getElementById('dateTime');
    if (dateTimeElement) {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        dateTimeElement.textContent = new Intl.DateTimeFormat('pt-BR', options).format(now);
    }
}

// Atualizar a cada minuto
setInterval(updateDateTime, 60000);
updateDateTime();

// ===== CONFIRMAÇÃO DE EXCLUSÃO =====
function confirmDelete(id, name = 'este item') {
    if (confirm(`Tem certeza que deseja deletar ${name}?`)) {
        return true;
    }
    return false;
}

// ===== MÁSCARA DE ENTRADA =====
function applyMask(input, mask) {
    input.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        let maskedValue = '';
        let maskIndex = 0;

        for (let i = 0; i < mask.length && maskIndex < value.length; i++) {
            if (mask[i] === '#') {
                maskedValue += value[maskIndex];
                maskIndex++;
            } else {
                maskedValue += mask[i];
            }
        }

        this.value = maskedValue;
    });
}

// ===== DEBOUNCE =====
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// ===== THROTTLE =====
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// ===== INICIALIZAR =====
document.addEventListener('DOMContentLoaded', function() {
    // Aplicar máscaras
    document.querySelectorAll('[data-mask]').forEach(input => {
        applyMask(input, input.dataset.mask);
    });

    // Fechar toast ao clicar
    document.addEventListener('click', function(e) {
        if (e.target.closest('.toast')) {
            e.target.closest('.toast').remove();
        }
    });
});

// ===== ANIMAÇÃO DE CARREGAMENTO =====
function showLoading(element) {
    element.disabled = true;
    element.dataset.originalText = element.textContent;
    element.textContent = '⏳ Carregando...';
}

function hideLoading(element) {
    element.disabled = false;
    element.textContent = element.dataset.originalText || 'Enviar';
}

// ===== EXPORTAR PARA CSV =====
function exportToCSV(filename, data) {
    let csv = [];
    
    // Headers
    if (data.length > 0) {
        csv.push(Object.keys(data[0]).join(','));
    }
    
    // Dados
    data.forEach(row => {
        csv.push(Object.values(row).map(v => `"${v}"`).join(','));
    });
    
    // Download
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// ===== IMPRIMIR =====
function printElement(elementId) {
    const printWindow = window.open('', '', 'height=400,width=600');
    const element = document.getElementById(elementId);
    
    printWindow.document.write('<html><head><title>Imprimir</title>');
    printWindow.document.write('<link rel="stylesheet" href="css/style.css">');
    printWindow.document.write('</head><body>');
    printWindow.document.write(element.innerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

