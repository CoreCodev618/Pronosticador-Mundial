/**
 * THEME.JS - Gestión de tema oscuro/claro
 */

// Verificar preferencia del sistema
const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

// Cargar tema guardado o usar preferencia del sistema
const savedTheme = localStorage.getItem('theme') || (prefersDark ? 'dark' : 'light');

// Aplicar tema al cargar
document.documentElement.setAttribute('data-theme', savedTheme);

/**
 * Alternar tema
 */
function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    // Actualizar icono del botón si existe
    const themeBtn = document.getElementById('themeToggle');
    if (themeBtn) {
        themeBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
    }
}

/**
 * Crear botón de toggle de tema
 */
function createThemeToggle() {
    const btn = document.createElement('button');
    btn.id = 'themeToggle';
    btn.className = 'btn btn-outline btn-sm';
    btn.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
    btn.onclick = toggleTheme;
    btn.title = 'Alternar modo oscuro';
    btn.style.cssText = 'position: fixed; bottom: 20px; right: 20px; z-index: 9999; width: 50px; height: 50px; border-radius: 50%; font-size: 1.5rem; padding: 0;';
    
    document.body.appendChild(btn);
}

// Crear botón al cargar
document.addEventListener('DOMContentLoaded', createThemeToggle);

// Escuchar cambios en la preferencia del sistema
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    if (!localStorage.getItem('theme')) {
        document.documentElement.setAttribute('data-theme', e.matches ? 'dark' : 'light');
    }
});
