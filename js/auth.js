// =============================
// Authentication Service
// =============================
class AgroTrustAuth {
    constructor() {
        this.currentUser = null;
        this.token = null;
    }
    
    // Login user
    async login(email, password) {
        // Example: API call could be used instead of simulation
        // return await AuthUtils.makeRequest('/api/login', { email, password });

        return new Promise((resolve, reject) => {
            setTimeout(() => {
                if (email === 'farmer@example.com' && password === 'password123') {
                    this.currentUser = {
                        id: 'user-123',
                        name: 'Farmer Rahman',
                        email: email,
                        role: 'farmer',
                        walletAddress: '0x123...abc'
                    };
                    this.token = 'simulated-jwt-token';
                    resolve(this.currentUser);
                } else if (email === 'admin@agrotrust.org' && password === 'admin123') {
                    this.currentUser = {
                        id: 'admin-001',
                        name: 'Admin User',
                        email: email,
                        role: 'admin'
                    };
                    this.token = 'simulated-admin-jwt-token';
                    resolve(this.currentUser);
                } else {
                    reject(new Error('Invalid email or password'));
                }
            }, 1000);
        });
    }
    
    // Logout user
    logout() {
        this.currentUser = null;
        this.token = null;
        window.location.href = 'index.html';
    }
    
    // Check if user is logged in
    isAuthenticated() {
        return !!this.currentUser;
    }
    
    // Get current user
    getCurrentUser() {
        return this.currentUser;
    }
}

// =============================
// Utility functions
// =============================
class AuthUtils {
    static async makeRequest(url, data) {
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            return await response.json();
        } catch (error) {
            console.error('API request failed:', error);
            throw error;
        }
    }

    static setLoading(button, isLoading) {
        const spinner = button.querySelector('.fa-spinner');
        const text = button.querySelector('span');
        
        if (isLoading) {
            if (spinner) spinner.style.display = 'inline-block';
            if (text) text.textContent = 'Processing...';
            button.disabled = true;
        } else {
            if (spinner) spinner.style.display = 'none';
            if (text) text.textContent = 'Login';
            button.disabled = false;
        }
    }

    static validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    static validatePassword(password) {
        return password.length >= 6;
    }
}

// =============================
// Initialize auth service
// =============================
const agroTrustAuth = new AgroTrustAuth();

// =============================
// Login form handler
// =============================
window.handleLogin = async function(event) {
    event.preventDefault();
    const email = document.getElementById('loginEmail').value;
    const password = document.getElementById('loginPassword').value;
    const loginBtn = document.getElementById('loginBtn');
    const loginError = document.getElementById('loginError');
    
    if (!AuthUtils.validateEmail(email)) {
        loginError.textContent = 'Please enter a valid email address.';
        return;
    }

    if (!AuthUtils.validatePassword(password)) {
        loginError.textContent = 'Password must be at least 6 characters long.';
        return;
    }

    AuthUtils.setLoading(loginBtn, true);
    loginError.textContent = '';
    
    try {
        const user = await agroTrustAuth.login(email, password);
        if (user.role === 'admin') {
            window.location.href = 'admin.html';
        } else {
            window.location.href = 'dashboard.html';
        }
    } catch (error) {
        loginError.textContent = error.message;
        AuthUtils.setLoading(loginBtn, false);
    }
};

// =============================
// Logout handler
// =============================
window.handleLogout = function() {
    agroTrustAuth.logout();
};

// =============================
// DOM Events
// =============================
document.addEventListener('DOMContentLoaded', function() {
    // Attach logout buttons
    const logoutButtons = document.querySelectorAll('.logout-btn, #logout, #adminLogout');
    logoutButtons.forEach(button => {
        button.addEventListener('click', handleLogout);
    });
    
    // Protect admin routes
    if (window.location.pathname.includes('admin.html')) {
        const user = agroTrustAuth.getCurrentUser();
        if (!user || user.role !== 'admin') {
            window.location.href = 'index.html';
        }
    }
    
    // Protect farmer routes
    if (window.location.pathname.includes('dashboard.html') || 
        window.location.pathname.includes('certification.html')) {
        const user = agroTrustAuth.getCurrentUser();
        if (!user || user.role !== 'farmer') {
            window.location.href = 'index.html';
        }
    }

    // Handle social login
    document.querySelectorAll('.btn-social').forEach(button => {
        button.addEventListener('click', function() {
            const platform = this.classList.contains('google') ? 'Google' : 'Facebook';
            alert(`${platform} login would be implemented here`);
        });
    });
});
