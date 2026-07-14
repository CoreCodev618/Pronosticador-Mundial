/**
 * AUTH.JS - Gestión de autenticación
 */

// Estado de autenticación
let currentUser = null;
let authToken = localStorage.getItem('authToken');

/**
 * Verificar si el usuario está autenticado
 */
function isAuthenticated() {
    return !!authToken;
}

/**
 * Obtener usuario actual
 */
async function getCurrentUser() {
    if (!authToken) return null;
    
    if (currentUser) return currentUser;
    
    try {
        const response = await apiRequest('GET', CONFIG.ENDPOINTS.ME);
        if (response.success) {
            currentUser = response.data;
            updateUI();
            return currentUser;
        }
    } catch (error) {
        console.error('Error getting user:', error);
        logout();
    }
    return null;
}

/**
 * Registrar usuario
 */
async function register(username, email, password, fullName = null) {
    try {
        const data = {
            username,
            email,
            password,
            full_name: fullName
        };
        
        const response = await fetch(`${CONFIG.API_BASE}${CONFIG.ENDPOINTS.REGISTER}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            authToken = result.data.token;
            localStorage.setItem('authToken', authToken);
            currentUser = result.data.user;
            updateUI();
            return { success: true };
        } else {
            return { success: false, error: result.error };
        }
    } catch (error) {
        return { success: false, error: 'Error de conexión' };
    }
}

/**
 * Iniciar sesión
 */
async function login(email, password) {
    try {
        const data = { email, password };
        
        const response = await fetch(`${CONFIG.API_BASE}${CONFIG.ENDPOINTS.LOGIN}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            authToken = result.data.token;
            localStorage.setItem('authToken', authToken);
            currentUser = result.data.user;
            updateUI();
            return { success: true };
        } else {
            return { success: false, error: result.error };
        }
    } catch (error) {
        return { success: false, error: 'Error de conexión' };
    }
}

/**
 * Cerrar sesión
 */
function logout() {
    authToken = null;
    currentUser = null;
    localStorage.removeItem('authToken');
    updateUI();
    
    // Redirigir al inicio si no estamos en una página pública
    const publicPages = ['index.html', 'login.html', 'register.html'];
    const currentPage = window.location.pathname.split('/').pop();
    
    if (!publicPages.includes(currentPage) && currentPage !== '') {
        window.location.href = 'index.html';
    }
}

/**
 * Actualizar UI según estado de autenticación
 */
function updateUI() {
    const navAuth = document.getElementById('navAuth');
    const navUser = document.getElementById('navUser');
    
    if (currentUser) {
        if (navAuth) navAuth.classList.add('hidden');
        if (navUser) {
            navUser.classList.remove('hidden');
            document.getElementById('userName').textContent = currentUser.username;
            document.getElementById('userPoints').textContent = `${currentUser.points || 0} pts`;
        }
    } else {
        if (navAuth) navAuth.classList.remove('hidden');
        if (navUser) navUser.classList.add('hidden');
    }
}

/**
 * Hacer petición con token de autenticación
 */
async function authRequest(method, endpoint, data = null) {
    const headers = {
        'Content-Type': 'application/json'
    };
    
    if (authToken) {
        headers['Authorization'] = `Bearer ${authToken}`;
    }
    
    const options = {
        method,
        headers
    };
    
    if (data && (method === 'POST' || method === 'PUT')) {
        options.body = JSON.stringify(data);
    }
    
    const response = await fetch(`${CONFIG.API_BASE}${endpoint}`, options);
    return await response.json();
}

/**
 * Inicializar autenticación al cargar la página
 */
document.addEventListener('DOMContentLoaded', () => {
    if (authToken) {
        getCurrentUser();
    } else {
        updateUI();
    }
});
