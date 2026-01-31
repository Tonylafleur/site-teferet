// JavaScript spécifique aux statistiques
class StatisticsManager {
    constructor() {
        this.charts = {};
        this.currentPeriod = '30';
        this.init();
    }

    init() {
        this.initEventListeners();
        this.loadInitialData();
        this.setupAutoRefresh();
    }

    initEventListeners() {
        // Filtre de période
        document.getElementById('periodSelect').addEventListener('change', (e) => {
            this.currentPeriod = e.target.value;
            this.refreshAllCharts();
        });

        // Boutons d'export
        document.querySelectorAll('[data-export]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.exportChart(e.target.dataset.export);
            });
        });

        // Actualisation manuelle
        document.getElementById('refreshStats').addEventListener('click', () => {
            this.refreshAllCharts();
        });
    }

    async loadInitialData() {
        try {
            this.showLoading();
            
            const response = await fetch(`/admin/api/statistics?period=${this.currentPeriod}`);
            const data = await response.json();
            
            this.updateAllCharts(data);
            this.hideLoading();
            
        } catch (error) {
            console.error('Erreur chargement données:', error);
            this.showError('Erreur lors du chargement des données');
        }
    }

    async refreshAllCharts() {
        await this.loadInitialData();
        adminApp.showNotification('Statistiques mises à jour', 'success');
    }

    updateAllCharts(data) {
        // Mettre à jour tous les graphiques avec les nouvelles données
        this.updateRevenueChart(data.revenue);
        this.updateOrdersChart(data.orders);
        this.updateProductsChart(data.products);
        this.updateCategoriesChart(data.categories);
        this.updateKPIs(data.kpis);
    }

    updateRevenueChart(revenueData) {
        if (this.charts.revenue) {
            this.charts.revenue.data.datasets[0].data = revenueData.values;
            this.charts.revenue.data.labels = revenueData.labels;
            this.charts.revenue.update();
        }
    }

    updateOrdersChart(ordersData) {
        if (this.charts.orders) {
            this.charts.orders.data.datasets[0].data = ordersData.values;
            this.charts.orders.update();
        }
    }

    updateProductsChart(productsData) {
        if (this.charts.products) {
            this.charts.products.data.datasets[0].data = productsData.values;
            this.charts.products.data.labels = productsData.labels;
            this.charts.products.update();
        }
    }

    updateCategoriesChart(categoriesData) {
        if (this.charts.categories) {
            this.charts.categories.data.datasets[0].data = categoriesData.values;
            this.charts.categories.update();
        }
    }

    updateKPIs(kpis) {
        // Mettre à jour les indicateurs KPI
        document.querySelectorAll('[data-kpi]').forEach(element => {
            const kpiKey = element.dataset.kpi;
            if (kpis[kpiKey]) {
                element.textContent = kpis[kpiKey].value;
                
                // Mettre à jour la tendance
                const trendElement = element.parentElement.querySelector('.kpi-trend');
                if (trendElement) {
                    trendElement.className = `kpi-trend ${kpis[kpiKey].trend}`;
                    trendElement.innerHTML = `
                        <i class="fas fa-arrow-${kpis[kpiKey].trend === 'positive' ? 'up' : 'down'}"></i>
                        <span>${kpis[kpiKey].change}</span>
                    `;
                }
            }
        });
    }

    exportChart(chartType) {
        const chart = this.charts[chartType];
        if (chart) {
            const image = chart.toBase64Image();
            const link = document.createElement('a');
            link.download = `graphique-${chartType}-${new Date().toISOString().split('T')[0]}.png`;
            link.href = image;
            link.click();
        }
    }

    showLoading() {
        document.querySelectorAll('.chart-container').forEach(container => {
            container.classList.add('loading');
        });
    }

    hideLoading() {
        document.querySelectorAll('.chart-container').forEach(container => {
            container.classList.remove('loading');
        });
    }

    showError(message) {
        adminApp.showNotification(message, 'error');
    }

    setupAutoRefresh() {
        // Actualisation automatique toutes les 5 minutes
        setInterval(() => {
            this.refreshAllCharts();
        }, 300000);
    }

    // Méthodes utilitaires pour le formatage
    formatCurrency(amount) {
        return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
    }

    formatPercentage(value) {
        return value.toFixed(1) + '%';
    }

    formatNumber(value) {
        return new Intl.NumberFormat('fr-FR').format(value);
    }
}

// Initialisation
document.addEventListener('DOMContentLoaded', () => {
    window.statisticsManager = new StatisticsManager();
});

// Fonctions globales pour les callbacks HTML
function updateCharts(period) {
    if (window.statisticsManager) {
        window.statisticsManager.currentPeriod = period;
        window.statisticsManager.refreshAllCharts();
    }
}

function exportStatistics() {
    if (window.statisticsManager) {
        // Exporter toutes les données
        const data = {
            timestamp: new Date().toISOString(),
            period: window.statisticsManager.currentPeriod,
            charts: Object.keys(window.statisticsManager.charts)
        };
        
        const blob = new Blob([JSON.stringify(data, null, 2)], { 
            type: 'application/json' 
        });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `statistiques-completes-${new Date().toISOString().split('T')[0]}.json`;
        a.click();
        URL.revokeObjectURL(url);
        
        adminApp.showNotification('Export des données démarré', 'success');
    }
}

function toggleChartType(chartId) {
    const chart = Chart.getChart(chartId);
    if (chart) {
        const newType = chart.config.type === 'line' ? 'bar' : 'line';
        chart.config.type = newType;
        chart.update();
        
        adminApp.showNotification(`Graphique changé en ${newType}`, 'info');
    }
}