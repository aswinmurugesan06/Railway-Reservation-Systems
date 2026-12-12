// frontend/script.js
// Shared frontend logic for authentication, train search, booking, and dashboard.

const API_BASE = '../backend';

/**
 * Helper to call PHP backend endpoints and parse JSON.
 */
async function apiRequest(endpoint, options = {}) {
    const response = await fetch(`${API_BASE}/${endpoint}`, {
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            ...(options.headers || {}),
        },
        ...options,
    });
    const data = await response.json();
    return { ok: response.ok, status: response.status, data };
}

/**
 * Display an alert message in a target element.
 */
function showAlert(elementId, message, type = 'error') {
    const el = document.getElementById(elementId);
    if (!el) return;
    el.textContent = message;
    el.className = `alert alert-${type} show`;
}

function hideAlert(elementId) {
    const el = document.getElementById(elementId);
    if (el) el.className = 'alert';
}

/**
 * Check session status and update navigation links.
 */
async function initNavbar() {
    const navAuth = document.getElementById('nav-auth-links');
    if (!navAuth) return;

    try {
        const { data } = await apiRequest('login.php', { method: 'GET' });
        if (data.authenticated) {
            navAuth.innerHTML = `
                <li><a href="dashboard.html">Dashboard</a></li>
                <li><button id="logout-btn" type="button">Logout (${escapeHtml(data.user.full_name)})</button></li>
            `;
            document.getElementById('logout-btn').addEventListener('click', handleLogout);
        } else {
            navAuth.innerHTML = `
                <li><a href="login.html">Login</a></li>
                <li><a href="register.html" class="btn-nav-primary">Register</a></li>
            `;
        }
    } catch (err) {
        console.error('Failed to check auth state:', err);
    }
}

async function handleLogout() {
    await apiRequest('logout.php', { method: 'POST' });
    window.location.href = 'login.html';
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatTime(timeStr) {
    if (!timeStr) return '';
    const [hours, minutes] = timeStr.split(':');
    const h = parseInt(hours, 10);
    const ampm = h >= 12 ? 'PM' : 'AM';
    const h12 = h % 12 || 12;
    return `${h12}:${minutes} ${ampm}`;
}

function getTodayDate() {
    return new Date().toISOString().split('T')[0];
}

document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
});
