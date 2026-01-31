// Gestion du changement de langue
document.getElementById('language-switcher')?.addEventListener('change', function(e) {
    const lang = e.target.value;
    fetch('/change-language', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ lang: lang })
    }).then(() => {
        window.location.reload();
    });
});

// Gestion de l'ajout au panier
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.dataset.productId;
        
        fetch('/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                product_id: productId,
                quantity: 1 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour le compteur du panier
                const cartCount = document.querySelector('.cart-count');
                cartCount.textContent = data.cart_count;
                
                // Afficher un message de confirmation
                showNotification('Produit ajouté au panier!', 'success');
            } else {
                showNotification('Erreur lors de l\'ajout au panier', 'error');
            }
        });
    });
});

// Fonction de notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 5px;
        color: white;
        z-index: 10000;
        transition: all 0.3s ease;
    `;
    
    if (type === 'success') {
        notification.style.background = '#27ae60';
    } else if (type === 'error') {
        notification.style.background = '#e74c3c';
    } else {
        notification.style.background = '#3498db';
    }
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Gestion des devises
function convertCurrency(amount, fromCurrency, toCurrency) {
    const rates = {
        'FCFA': 1,
        'EUR': 655.96,
        'USD': 600.00,
        'RUB': 6.50
    };
    
    if (fromCurrency === toCurrency) return amount;
    
    // Convertir d'abord en FCFA puis vers la devise cible
    const amountInFCFA = amount * rates[fromCurrency];
    return amountInFCFA / rates[toCurrency];
}

// Système de recherche en temps réel
const searchInput = document.getElementById('search-products');
if (searchInput) {
    searchInput.addEventListener('input', debounce(function(e) {
        const query = e.target.value;
        if (query.length > 2) {
            performSearch(query);
        }
    }, 300));
}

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

function performSearch(query) {
    fetch(`/products/search?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(products => {
            displaySearchResults(products);
        });
}