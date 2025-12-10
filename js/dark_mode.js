// js/dark_mode.js
document.addEventListener('DOMContentLoaded', function () {
  const root = document.documentElement;
  const toggle = document.getElementById('dark-toggle');

  function applyMode(mode) {
    if (mode === 'dark') {
      root.classList.add('dark-theme');
    } else {
      root.classList.remove('dark-theme');
    }
    updateToggle();
  }

  function updateToggle() {
    if (!toggle) return;
    if (root.classList.contains('dark-theme')) {
      toggle.innerHTML = '🌙'; // luna
      toggle.setAttribute('aria-pressed', 'true');
    } else {
      toggle.innerHTML = '☀️'; // sol
      toggle.setAttribute('aria-pressed', 'false');
    }
  }

  // Leer preferencia guardada
  const stored = localStorage.getItem('darkMode');
  if (stored) {
    applyMode(stored);
  } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
    applyMode('dark');
  } else {
    applyMode('light');
  }

  if (toggle) {
    toggle.addEventListener('click', function () {
      const isDark = root.classList.toggle('dark-theme');
      localStorage.setItem('darkMode', isDark ? 'dark' : 'light');
      updateToggle();
    });
  }
});