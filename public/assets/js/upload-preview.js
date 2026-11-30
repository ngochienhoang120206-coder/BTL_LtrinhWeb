// upload-preview.js
(function () {
  'use strict';

  const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];

  function initUploadZone(zone) {
    const input = zone.querySelector('input[type="file"]');
    const previewImg = zone.querySelector('[data-upload-preview]');
    const metaEl = zone.querySelector('[data-upload-meta]');
    const errorEl = zone.querySelector('[data-upload-error]');
    const maxKb = parseInt(zone.getAttribute('data-max-kb') || '2048', 10);
    const configuredTypes = (zone.getAttribute('data-upload-allowed') || '').split(',').map(function (type) { return type.trim(); }).filter(Boolean);
    const allowedTypes = configuredTypes.length ? configuredTypes : ALLOWED_TYPES;

    if (!input) return;

    function setError(message) {
      if (errorEl) errorEl.textContent = message || '';
    }

    function handleFile(file) {
      if (!file) return;
      setError('');

      if (!allowedTypes.includes(file.type)) {
        input.value = '';
        setError('Định dạng ảnh không hợp lệ. Vui lòng chọn JPG, PNG, WebP hoặc SVG.');
        return;
      }

      const fileKb = Math.round(file.size / 1024);
      if (fileKb > maxKb) {
        input.value = '';
        setError('Dung lượng ảnh (' + fileKb + ' KB) vượt quá giới hạn cho phép (' + maxKb + ' KB).');
        return;
      }

      const reader = new FileReader();
      reader.onload = function (event) {
        if (previewImg && event.target && typeof event.target.result === 'string') {
          previewImg.src = event.target.result;
          previewImg.alt = 'Xem trước ' + file.name;
        }
        if (metaEl) {
          metaEl.textContent = 'Đã chọn: ' + file.name + ' (' + fileKb + ' KB)';
        }
      };
      reader.readAsDataURL(file);
    }

    input.addEventListener('change', function () {
      if (input.files && input.files[0]) {
        handleFile(input.files[0]);
      }
    });

    ['dragenter', 'dragover'].forEach(function (eventName) {
      zone.addEventListener(eventName, function (event) {
        event.preventDefault();
        zone.classList.add('is-dragover');
      });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
      zone.addEventListener(eventName, function (event) {
        event.preventDefault();
        zone.classList.remove('is-dragover');
      });
    });

    zone.addEventListener('drop', function (event) {
      const files = event.dataTransfer ? event.dataTransfer.files : null;
      if (files && files[0]) {
        try {
          const dt = new DataTransfer();
          dt.items.add(files[0]);
          input.files = dt.files;
        } catch (err) {
          // Bỏ qua nếu trình duyệt không hỗ trợ gán DataTransfer
        }
        handleFile(files[0]);
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-upload-zone]').forEach(initUploadZone);
  });
})();