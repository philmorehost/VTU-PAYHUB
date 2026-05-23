// PayHub Main JavaScript
console.log('PayHub JS loaded');

// API Helper
const api = {
    async call(endpoint, method = 'GET', data = null) {
        const options = {
            method,
            headers: { 'Content-Type': 'application/json' }
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(endpoint, options);
        return response.json();
    },

    // Auth
    async register(email, phone, password, firstname, lastname) {
        return this.call('/api/auth/register', 'POST', {
            email, phone, password, firstname, lastname
        });
    },

    async login(email, password) {
        return this.call('/api/auth/login', 'POST', { email, password });
    },

    // Wallet
    async getBalance() {
        return this.call('/api/wallet/balance');
    },

    async fundWallet(amount, gateway = 'paystack') {
        return this.call('/api/wallet/fund', 'POST', { amount, gateway });
    },

    // Transactions
    async buyAirtime(network, phone, amount) {
        return this.call('/api/transactions/airtime', 'POST', {
            network, phone, amount
        });
    },

    async buyData(network, phone, amount, planId) {
        return this.call('/api/transactions/data', 'POST', {
            network, phone, amount, plan_id: planId
        });
    }
};

// UI Helpers
function showNotification(message, type = 'info') {
    const classes = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500',
        warning: 'bg-yellow-500'
    };

    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${classes[type]} text-white px-6 py-3 rounded-lg shadow-lg`;
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => notification.remove(), 3000);
}

// Loading state
function setLoading(element, isLoading) {
    if (isLoading) {
        element.disabled = true;
        element.classList.add('opacity-50');
    } else {
        element.disabled = false;
        element.classList.remove('opacity-50');
    }
}
