/**
 * theme.js
 * Pengelola tema terang/gelap & menu mobile agar konsisten di seluruh halaman.
 */

export function applyInitialTheme() {
  try {
    const savedTheme = localStorage.getItem('futsal_theme');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    const activeTheme = savedTheme || (prefersDark ? 'dark' : 'light');
    if (activeTheme === 'dark') {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
    document.documentElement.setAttribute('data-theme', activeTheme);
    document.documentElement.style.colorScheme = activeTheme;
  } catch (e) {}
}

export function syncThemeIcons(theme) {
  const sun = document.getElementById('themeIconSun');
  const moon = document.getElementById('themeIconMoon');
  if (theme === 'dark') {
    if (sun) sun.style.display = 'block';
    if (moon) moon.style.display = 'none';
  } else {
    if (sun) sun.style.display = 'none';
    if (moon) moon.style.display = 'block';
  }
}

export function toggleTheme() {
  const isDark = document.documentElement.classList.contains('dark');
  const targetTheme = isDark ? 'light' : 'dark';
  if (targetTheme === 'dark') {
    document.documentElement.classList.add('dark');
  } else {
    document.documentElement.classList.remove('dark');
  }
  document.documentElement.setAttribute('data-theme', targetTheme);
  document.documentElement.style.colorScheme = targetTheme;
  localStorage.setItem('futsal_theme', targetTheme);
  syncThemeIcons(targetTheme);
}

export function toggleMobileMenu() {
  const drawer = document.getElementById('mobileDrawer');
  if (drawer) drawer.classList.toggle('open');
}

export function initThemeControls() {
  const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
  syncThemeIcons(currentTheme);
  window.toggleTheme = toggleTheme;
  window.toggleMobileMenu = toggleMobileMenu;
}
