import { initThemeControls } from './theme.js';
import {
  apiRequest,
  getAuthToken,
  getStoredCustomer,
  renderHeaderAuth,
  sanitizeLocalRedirect,
  saveAuthSession
} from './api.js';

function showAuthError(message) {
  const errBox = document.getElementById('authErrorAlert');
  if (!errBox) return;
  if (message) {
    errBox.textContent = message;
    errBox.style.display = 'block';
  } else {
    errBox.style.display = 'none';
  }
}

function switchAuthTab(tab) {
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const btnLogin = document.getElementById('authTabLogin');
  const btnReg = document.getElementById('authTabRegister');

  showAuthError('');
  if (tab === 'register') {
    loginForm.style.display = 'none';
    registerForm.style.display = 'flex';
    btnReg.classList.add('active');
    btnLogin.classList.remove('active');
  } else {
    registerForm.style.display = 'none';
    loginForm.style.display = 'flex';
    btnLogin.classList.add('active');
    btnReg.classList.remove('active');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  initThemeControls();
  const yearEl = document.getElementById('footerYear');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  if (getAuthToken() && getStoredCustomer()) {
    window.location.href = '/profil';
    return;
  }

  renderHeaderAuth({ activePage: 'login' });

  const params = new URLSearchParams(window.location.search);
  const redirectTarget = sanitizeLocalRedirect(params.get('redirect'), '/#bookingFlowSection');
  const initialTab = params.get('tab') === 'register' ? 'register' : 'login';
  const reason = params.get('reason') || '';

  if (reason === 'booking') {
    const reasonEl = document.getElementById('authReasonAlert');
    if (reasonEl) reasonEl.style.display = 'block';
  }

  switchAuthTab(initialTab);

  document.getElementById('authTabLogin').addEventListener('click', () => switchAuthTab('login'));
  document.getElementById('authTabRegister').addEventListener('click', () => switchAuthTab('register'));

  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = targetId ? document.getElementById(targetId) : null;
      if (!input) return;

      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';

      const eyeIcon = btn.querySelector('.icon-eye');
      const eyeOffIcon = btn.querySelector('.icon-eye-off');
      if (eyeIcon) eyeIcon.style.display = isHidden ? 'none' : 'block';
      if (eyeOffIcon) eyeOffIcon.style.display = isHidden ? 'block' : 'none';
      btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
    });
  });

  document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    showAuthError('');
    const btn = document.getElementById('btnLoginSubmit');
    const phone = document.getElementById('loginPhone').value.trim();
    const password = document.getElementById('loginPassword').value;

    btn.disabled = true;
    btn.textContent = 'Memproses...';

    try {
      const { ok, data } = await apiRequest('/auth/login', {
        method: 'POST',
        body: { phone_number: phone, password }
      });

      if (ok && data.success) {
        saveAuthSession(data.token, data.customer);
        window.location.href = redirectTarget;
      } else {
        showAuthError(data.message || 'Gagal login. Periksa kembali nomor WhatsApp dan password Anda.');
      }
    } catch (err) {
      showAuthError('Tidak dapat terhubung ke server backend Laravel.');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Login';
    }
  });

  document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    showAuthError('');

    const name = document.getElementById('regName').value.trim();
    const phone = document.getElementById('regPhone').value.trim();
    const password = document.getElementById('regPassword').value;
    const passwordConfirmation = document.getElementById('regPasswordConfirm').value;

    if (password !== passwordConfirmation) {
      showAuthError('Konfirmasi password tidak cocok.');
      return;
    }

    const btn = document.getElementById('btnRegisterSubmit');
    btn.disabled = true;
    btn.textContent = 'Mendaftarkan...';

    try {
      const { ok, data } = await apiRequest('/auth/register', {
        method: 'POST',
        body: {
          name,
          phone_number: phone,
          password,
          password_confirmation: passwordConfirmation
        }
      });

      if (ok && data.success) {
        saveAuthSession(data.token, data.customer);
        window.location.href = redirectTarget;
      } else {
        showAuthError(data.message || 'Gagal mendaftar. Periksa kembali data Anda.');
      }
    } catch (err) {
      showAuthError('Tidak dapat terhubung ke server backend Laravel.');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Daftar';
    }
  });
});
