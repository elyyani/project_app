/**
 * api.js
 * Client HTTP untuk berkomunikasi dengan Backend Laravel REST API (Sanctum Bearer Token).
 */

export const API_BASE = (import.meta.env.VITE_API_BASE || '/api').replace(/\/$/, '');

const TOKEN_KEY = 'futsal_auth_token';
const CUSTOMER_KEY = 'futsal_customer';

export function getAuthToken() {
  return localStorage.getItem(TOKEN_KEY) || '';
}

export function getStoredCustomer() {
  try {
    const raw = localStorage.getItem(CUSTOMER_KEY);
    return raw ? JSON.parse(raw) : null;
  } catch (e) {
    return null;
  }
}

export function saveAuthSession(token, customer) {
  localStorage.setItem(TOKEN_KEY, token);
  localStorage.setItem(CUSTOMER_KEY, JSON.stringify(customer));
}

export function clearAuthSession() {
  localStorage.removeItem(TOKEN_KEY);
  localStorage.removeItem(CUSTOMER_KEY);
}

export function sanitizeLocalRedirect(target, fallback = '/#bookingFlowSection') {
  const raw = String(target || '').trim();
  if (!raw) return fallback;
  if (/^(https?:|\/\/|javascript:|data:)/i.test(raw) || /[\r\n]/.test(raw)) {
    return fallback;
  }
  if (!/^[a-zA-Z0-9_\-./?#=&%]+$/.test(raw)) {
    return fallback;
  }
  return raw;
}

export function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

export async function apiRequest(path, options = {}) {
  const headers = {
    Accept: 'application/json',
    ...(options.headers || {})
  };

  const token = getAuthToken();
  if (token) {
    headers.Authorization = `Bearer ${token}`;
  }

  let body = options.body;
  if (body && !(body instanceof FormData) && typeof body === 'object') {
    headers['Content-Type'] = 'application/json';
    body = JSON.stringify(body);
  }

  const res = await fetch(`${API_BASE}${path}`, {
    ...options,
    headers,
    body
  });

  let data = null;
  try {
    data = await res.json();
  } catch (e) {
    data = { success: false, message: 'Respons server tidak valid.' };
  }

  if (res.status === 401) {
    clearAuthSession();
  }

  return { status: res.status, ok: res.ok, data };
}

export async function logoutCustomer(redirectTo = '/') {
  try {
    if (getAuthToken()) {
      await apiRequest('/auth/logout', { method: 'POST' });
    }
  } catch (e) {
    // Abaikan error jaringan saat logout
  } finally {
    clearAuthSession();
    window.location.href = sanitizeLocalRedirect(redirectTo, '/');
  }
}

export function renderHeaderAuth({ activePage = '' } = {}) {
  const customer = getStoredCustomer();
  const token = getAuthToken();
  const isLoggedIn = Boolean(customer && token);

  const actionsContainer = document.getElementById('headerAuthActions');
  const mobileDrawer = document.getElementById('mobileDrawerAuth');

  if (actionsContainer) {
    if (isLoggedIn) {
      actionsContainer.innerHTML = `
        <a href="/profil" class="header-user-pill ${activePage === 'profil' ? 'active-pill' : ''}" title="Profil &amp; Riwayat Booking">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
          <span>${escapeHtml(customer.name)}</span>
        </a>
        <button type="button" id="btnHeaderLogout" class="btn-header-logout">Keluar</button>
      `;
      const btn = document.getElementById('btnHeaderLogout');
      if (btn) btn.addEventListener('click', () => logoutCustomer('/'));
    } else {
      const loginHref = activePage === 'login'
        ? '/login'
        : `/login?redirect=${encodeURIComponent('/#bookingFlowSection')}`;
      actionsContainer.innerHTML = `
        <a href="${loginHref}" class="btn-header-login ${activePage === 'login' ? 'active-login' : ''}">Login</a>
      `;
    }
  }

  if (mobileDrawer) {
    if (isLoggedIn) {
      mobileDrawer.innerHTML = `
        <a href="/profil" class="nav-link-item ${activePage === 'profil' ? 'active' : ''}">Profil &amp; Riwayat Booking</a>
        <a href="#logout" id="mobileLogoutLink" class="nav-link-item">Keluar</a>
      `;
      const link = document.getElementById('mobileLogoutLink');
      if (link) {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          logoutCustomer('/');
        });
      }
    } else {
      mobileDrawer.innerHTML = `
        <a href="/login?redirect=${encodeURIComponent('/#bookingFlowSection')}" class="nav-link-item ${activePage === 'login' ? 'active' : ''}">Login / Daftar</a>
      `;
    }
  }

  return isLoggedIn ? customer : null;
}
