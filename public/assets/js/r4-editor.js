(function () {
  'use strict';

  function initializeEditor(root) {
    const surface = root.querySelector('[data-r4-editor-surface]');
    const source = root.querySelector('[data-r4-editor-source]');
    if (!surface || !source) return;

    if (source.value.trim() !== '') {
      surface.innerHTML = source.value;
    }

    function sync() {
      source.value = surface.innerHTML.trim();
    }

    root.querySelectorAll('[data-r4-command]').forEach(function (button) {
      button.addEventListener('click', function () {
        surface.focus();
        const command = button.getAttribute('data-r4-command');
        const value = button.getAttribute('data-r4-value') || null;
        document.execCommand(command, false, value);
        sync();
      });
    });

    root.querySelectorAll('[data-r4-block]').forEach(function (button) {
      button.addEventListener('click', function () {
        surface.focus();
        document.execCommand('formatBlock', false, button.getAttribute('data-r4-block'));
        sync();
      });
    });

    surface.addEventListener('input', sync);
    const form = root.closest('form');
    if (form) {
      form.addEventListener('submit', function (event) {
        sync();
        if (surface.textContent.trim() === '') {
          event.preventDefault();
          surface.focus();
          surface.setAttribute('aria-invalid', 'true');
        } else {
          surface.removeAttribute('aria-invalid');
        }
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-r4-editor]').forEach(initializeEditor);
  });
})();
