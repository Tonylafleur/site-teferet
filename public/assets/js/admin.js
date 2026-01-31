// Administration JavaScript pour Teferet Cosmétiques

class AdminApp {
    constructor() {
        this.init();
    }

    init() {
        this.initSidebar();
        this.initDropdowns();
        this.initForms();
        this.initNotifications();
        this.initDataTables();
    }

    // Initialisation de la sidebar
    initSidebar() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('adminSidebar');
        
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }

        // Menu dropdown dans la sidebar
        const menuDropdowns = document.querySelectorAll('.menu-dropdown');
        menuDropdowns.forEach(dropdown => {
            const link = dropdown.querySelector('.menu-link');
            link.addEventListener('click', (e) => {
                e.preventDefault();
                dropdown.classList.toggle('active');
            });
        });
    }

    // Initialisation des dropdowns
    initDropdowns() {
        const dropdowns = document.querySelectorAll('.notification-dropdown, .user-dropdown');
        
        dropdowns.forEach(dropdown => {
            const button = dropdown.querySelector('button');
            const menu = dropdown.querySelector('.notification-menu, .user-menu');
            
            button.addEventListener('click', (e) => {
                e.stopPropagation();
                // Fermer les autres dropdowns
                dropdowns.forEach(other => {
                    if (other !== dropdown) {
                        other.classList.remove('active');
                    }
                });
                dropdown.classList.toggle('active');
            });
        });

        // Fermer les dropdowns en cliquant ailleurs
        document.addEventListener('click', () => {
            dropdowns.forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        });
    }

    // Initialisation des formulaires
    initForms() {
        // Validation des formulaires
        const forms = document.querySelectorAll('form[data-validate]');
        forms.forEach(form => {
            form.addEventListener('submit', this.validateForm);
        });

        // Confirmations de suppression
        const deleteForms = document.querySelectorAll('form[data-confirm]');
        deleteForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                const message = form.dataset.confirm || 'Êtes-vous sûr de vouloir effectuer cette action ?';
                if (!confirm(message)) {
                    e.preventDefault();
                }
            });
        });

        // Upload d'images avec preview
        const imageInputs = document.querySelectorAll('input[type="file"][accept^="image/"]');
        imageInputs.forEach(input => {
            input.addEventListener('change', this.handleImagePreview);
        });
    }

    // Gestion de la prévisualisation d'image
    handleImagePreview(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (e) => {
            // Créer ou mettre à jour la prévisualisation
            let preview = this.parentNode.querySelector('.image-preview');
            if (!preview) {
                preview = document.createElement('div');
                preview.className = 'image-preview';
                this.parentNode.appendChild(preview);
            }
            
            preview.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <button type="button" class="remove-preview" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
        };
        reader.readAsDataURL(file);
    }

    // Validation de formulaire
    validateForm(e) {
        const form = e.target;
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                this.highlightError(field, 'Ce champ est obligatoire');
            } else {
                this.removeError(field);
            }
        });

        if (!isValid) {
            e.preventDefault();
            this.showNotification('Veuillez remplir tous les champs obligatoires', 'error');
        }
    }

    // Mise en évidence des erreurs
    highlightError(field, message) {
        field.style.borderColor = '#e74c3c';
        
        let errorElement = field.parentNode.querySelector('.field-error');
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'field-error';
            field.parentNode.appendChild(errorElement);
        }
        errorElement.textContent = message;
    }

    removeError(field) {
        field.style.borderColor = '';
        const errorElement = field.parentNode.querySelector('.field-error');
        if (errorElement) {
            errorElement.remove();
        }
    }

    // Gestion des notifications
    initNotifications() {
        // Auto-hide des messages flash après 5 secondes
        const flashMessages = document.querySelectorAll('.flash-message');
        flashMessages.forEach(message => {
            setTimeout(() => {
                message.style.opacity = '0';
                setTimeout(() => message.remove(), 300);
            }, 5000);
        });
    }

    // Initialisation des tableaux de données
    initDataTables() {
        const tables = document.querySelectorAll('.data-table');
        tables.forEach(table => {
            this.enhanceTable(table);
        });
    }

    // Amélioration des tableaux
    enhanceTable(table) {
        // Tri des colonnes
        const headers = table.querySelectorAll('th[data-sort]');
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', () => {
                this.sortTable(table, header.cellIndex, header.dataset.sort);
            });
        });

        // Recherche en temps réel
        const searchInput = table.parentNode.querySelector('.table-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.filterTable(table, e.target.value);
            });
        }
    }

    // Tri du tableau
    sortTable(table, columnIndex, direction) {
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        const sortedRows = rows.sort((a, b) => {
            const aValue = a.cells[columnIndex].textContent.trim();
            const bValue = b.cells[columnIndex].textContent.trim();
            
            if (direction === 'asc') {
                return aValue.localeCompare(bValue);
            } else {
                return bValue.localeCompare(aValue);
            }
        });

        // Inverser la direction pour le prochain clic
        const header = table.querySelector(`th:nth-child(${columnIndex + 1})`);
        header.dataset.sort = direction === 'asc' ? 'desc' : 'asc';

        // Réinsérer les lignes triées
        sortedRows.forEach(row => tbody.appendChild(row));
    }

    // Filtrage du tableau
    filterTable(table, searchTerm) {
        const rows = table.querySelectorAll('tbody tr');
        const term = searchTerm.toLowerCase();
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    }

    // Affichage de notifications
    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `flash-message flash-${type}`;
        notification.innerHTML = `
            <div class="flash-content">
                <i class="fas fa-${this.getNotificationIcon(type)}"></i>
                <span>${message}</span>
            </div>
            <button class="flash-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto-remove après 5 secondes
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    getNotificationIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    // Export de données
    exportTable(tableId, format = 'csv') {
        const table = document.getElementById(tableId);
        if (!table) return;

        let data = '';
        const rows = table.querySelectorAll('tr');
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('th, td');
            const rowData = Array.from(cells).map(cell => {
                // Exclure les colonnes d'actions
                if (cell.querySelector('.action-buttons')) {
                    return '';
                }
                return `"${cell.textContent.trim().replace(/"/g, '""')}"`;
            }).filter(cell => cell !== '""').join(',');
            
            data += rowData + '\n';
        });

        this.downloadData(data, `export-${new Date().toISOString().split('T')[0]}.${format}`);
    }

    downloadData(data, filename) {
        const blob = new Blob([data], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.click();
        window.URL.revokeObjectURL(url);
    }

    // Chargement asynchrone
    async loadData(url, container) {
        try {
            container.innerHTML = '<div class="loading">Chargement...</div>';
            const response = await fetch(url);
            const data = await response.json();
            this.renderData(container, data);
        } catch (error) {
            console.error('Erreur de chargement:', error);
            container.innerHTML = '<div class="error">Erreur de chargement</div>';
        }
    }

    // Statistiques en temps réel
    updateStats() {
        const statsContainers = document.querySelectorAll('[data-stat]');
        statsContainers.forEach(container => {
            const statKey = container.dataset.stat;
            // Simuler une mise à jour (à remplacer par une vraie API)
            setTimeout(() => {
                const newValue = Math.floor(Math.random() * 100);
                container.textContent = newValue;
                container.classList.add('updated');
                setTimeout(() => container.classList.remove('updated'), 1000);
            }, 2000);
        });
    }
}

// Initialisation lorsque le DOM est chargé
document.addEventListener('DOMContentLoaded', () => {
    window.adminApp = new AdminApp();
});

// Utilitaires globaux
function confirmAction(message) {
    return confirm(message || 'Êtes-vous sûr de vouloir effectuer cette action ?');
}

function formatPrice(price, currency = 'FCFA') {
    return new Intl.NumberFormat('fr-FR').format(price) + ' ' + currency;
}

function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString('fr-FR');
}

// Gestion des onglets
function openTab(evt, tabName) {
    const tabcontent = document.querySelectorAll('.tabcontent');
    tabcontent.forEach(tab => {
        tab.style.display = 'none';
    });

    const tablinks = document.querySelectorAll('.tablink');
    tablinks.forEach(tab => {
        tab.classList.remove('active');
    });

    document.getElementById(tabName).style.display = 'block';
    evt.currentTarget.classList.add('active');
}