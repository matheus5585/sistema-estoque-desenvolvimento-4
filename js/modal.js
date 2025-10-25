// ===== MODAL FUNCTIONS =====
const Modal = {
    open(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    },

    close(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    },

    closeAll() {
        document.querySelectorAll('.modal.active').forEach(modal => {
            modal.classList.remove('active');
        });
        document.body.style.overflow = 'auto';
    },

    show(title, content, onConfirm = null, confirmText = 'Confirmar', cancelText = 'Cancelar') {
        const modal = document.getElementById('modal');
        const modalBody = document.getElementById('modalBody');
        
        modalBody.innerHTML = `
            <div class="modal-header">
                <h2 class="modal-title">${title}</h2>
            </div>
            <div class="modal-body">
                ${content}
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="Modal.close('modal')">
                    ${cancelText}
                </button>
                <button class="btn btn-primary" onclick="Modal.handleConfirm()">
                    ${confirmText}
                </button>
            </div>
        `;
        
        Modal.onConfirm = onConfirm;
        this.open('modal');
    },

    confirm(message, onConfirm, confirmText = 'Confirmar', cancelText = 'Cancelar') {
        this.show('Confirmação', `<p>${message}</p>`, onConfirm, confirmText, cancelText);
    },

    handleConfirm() {
        if (Modal.onConfirm && typeof Modal.onConfirm === 'function') {
            Modal.onConfirm();
        }
        this.close('modal');
    },

    alert(title, message) {
        this.show(title, `<p>${message}</p>`, null, 'OK', '');
        document.querySelector('.modal-footer button:nth-child(1)').style.display = 'none';
    }
};

// ===== MODAL EVENT LISTENERS =====
document.addEventListener('DOMContentLoaded', function() {
    // Fechar modal ao clicar no X
    document.querySelectorAll('.modal-close').forEach(closeBtn => {
        closeBtn.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Fechar modal ao clicar fora
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Fechar modal com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            Modal.closeAll();
        }
    });

    // Abrir modal ao clicar em botão com data-modal
    document.querySelectorAll('[data-modal]').forEach(btn => {
        btn.addEventListener('click', function() {
            const modalId = this.dataset.modal;
            Modal.open(modalId);
        });
    });
});

// ===== FORM MODAL =====
function openFormModal(formId, title, onSubmit) {
    const form = document.getElementById(formId);
    if (!form) return;

    const modal = document.getElementById('modal');
    const modalBody = document.getElementById('modalBody');

    modalBody.innerHTML = `
        <div class="modal-header">
            <h2 class="modal-title">${title}</h2>
        </div>
        <form id="formModal" class="modal-form">
            ${form.innerHTML}
        </form>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="Modal.close('modal')">
                Cancelar
            </button>
            <button type="submit" class="btn btn-primary" form="formModal">
                Salvar
            </button>
        </div>
    `;

    const formModal = document.getElementById('formModal');
    formModal.addEventListener('submit', function(e) {
        e.preventDefault();
        if (onSubmit && typeof onSubmit === 'function') {
            onSubmit(new FormData(this));
        }
        Modal.close('modal');
    });

    Modal.open('modal');
}

// ===== DELETE CONFIRMATION =====
function confirmAndDelete(id, name, deleteUrl) {
    Modal.confirm(
        `Tem certeza que deseja deletar "${name}"?`,
        () => {
            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Toast.success('Item deletado com sucesso');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    Toast.error(data.message || 'Erro ao deletar');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                Toast.error('Erro ao deletar item');
            });
        },
        'Deletar',
        'Cancelar'
    );
}

