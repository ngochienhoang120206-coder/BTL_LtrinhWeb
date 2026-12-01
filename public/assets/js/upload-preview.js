// upload-preview.js — Khung kéo-thả upload ảnh & xem trước cục bộ (dùng chung toàn dự án)
// Hỗ trợ 2 chế độ độc lập:
//   1. [data-upload-zone] : Thay thế 1 ảnh xem trước có sẵn (hỗ trợ JPG, PNG, WebP, SVG; giới hạn data-max-kb)
//   2. [data-upload-drop] : Upload đơn/nhiều ảnh kèm danh sách thumbnail & nút xóa (JPG, PNG, WebP; giới hạn data-max-mb)
(function () {
  'use strict';

  const SINGLE_ALLOWED = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];
  const MULTI_ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];

  function formatSize(bytes) {
    return bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.round(bytes / 1024) + ' KB';
  }

  /* --- Chế độ 1: Thay thế 1 ảnh trực tiếp ([data-upload-zone]) --- */
  function initUploadZone(zone) {
    const input = zone.querySelector('input[type="file"]');
    const previewImg = zone.querySelector('[data-upload-preview]');
    const metaEl = zone.querySelector('[data-upload-meta]');
    const errorEl = zone.querySelector('[data-upload-error]');
    const maxKb = parseInt(zone.getAttribute('data-max-kb') || '2048', 10);

    if (!input) return;

    function setError(message) {
      if (errorEl) errorEl.textContent = message || '';
    }

    function handleFile(file) {
      if (!file) return;
      setError('');

      if (!SINGLE_ALLOWED.includes(file.type)) {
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
      if (input.files && input.files[0]) handleFile(input.files[0]);
    });

    ['dragenter', 'dragover'].forEach(function (type) {
      zone.addEventListener(type, function (event) {
        event.preventDefault();
        zone.classList.add('is-dragover');
      });
    });

    ['dragleave', 'drop'].forEach(function (type) {
      zone.addEventListener(type, function (event) {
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

  /* --- Chế độ 2: Upload danh sách nhiều ảnh kèm nút xóa ([data-upload-drop]) --- */
  function showDropError(drop, message) {
    let box = drop.parentNode.querySelector('.form-error[data-upload-error]');
    if (!message) {
      if (box) box.remove();
      return;
    }
    if (!box) {
      box = document.createElement('span');
      box.className = 'form-error';
      box.setAttribute('data-upload-error', '');
      box.setAttribute('role', 'alert');
      drop.insertAdjacentElement('afterend', box);
    }
    box.textContent = message;
  }

  function initUploadDrop(drop) {
    const input = drop.querySelector('input[type="file"]');
    const list = document.getElementById(drop.dataset.preview);
    const maxBytes = (parseFloat(drop.dataset.maxMb) || 2) * 1048576;
    if (!input || !list) return;

    let files = [];

    function syncInput() {
      if (typeof DataTransfer === 'undefined') return;
      const dt = new DataTransfer();
      files.forEach(function (file) { dt.items.add(file); });
      input.files = dt.files;
    }

    function render() {
      list.querySelectorAll('img[data-object-url]').forEach(function (img) {
        URL.revokeObjectURL(img.src);
      });
      list.innerHTML = '';
      files.forEach(function (file, index) {
        const li = document.createElement('li');
        li.className = 'upload-thumb';

        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.dataset.objectUrl = '1';
        img.alt = 'Xem trước ảnh ' + file.name;

        const badge = document.createElement('span');
        badge.className = 'upload-thumb__badge';
        badge.textContent = 'Mới';

        const name = document.createElement('span');
        name.className = 'upload-thumb__name';
        name.textContent = file.name + ' · ' + formatSize(file.size);

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'upload-thumb__remove';
        remove.setAttribute('aria-label', 'Bỏ ảnh ' + file.name);
        remove.textContent = '×';
        remove.addEventListener('click', function () {
          files.splice(index, 1);
          syncInput();
          render();
        });

        li.appendChild(img);
        li.appendChild(badge);
        li.appendChild(name);
        li.appendChild(remove);
        list.appendChild(li);
      });
    }

    function addFiles(fileList) {
      const rejected = [];
      Array.from(fileList).forEach(function (file) {
        if (MULTI_ALLOWED.indexOf(file.type) === -1) {
          rejected.push(file.name + ' (sai định dạng)');
        } else if (file.size > maxBytes) {
          rejected.push(file.name + ' (lớn hơn ' + formatSize(maxBytes) + ')');
        } else if (input.multiple) {
          files.push(file);
        } else {
          files = [file];
        }
      });
      showDropError(drop, rejected.length ? 'Không nhận: ' + rejected.join(', ') + '. Chỉ chấp nhận JPG, PNG, WEBP.' : '');
      syncInput();
      render();
    }

    input.addEventListener('change', function () {
      addFiles(input.files);
    });

    ['dragenter', 'dragover'].forEach(function (type) {
      drop.addEventListener(type, function (event) {
        event.preventDefault();
        drop.classList.add('is-dragover');
      });
    });

    ['dragleave', 'dragend', 'drop'].forEach(function (type) {
      drop.addEventListener(type, function () {
        drop.classList.remove('is-dragover');
      });
    });

    drop.addEventListener('drop', function (event) {
      event.preventDefault();
      if (event.dataTransfer && event.dataTransfer.files.length) addFiles(event.dataTransfer.files);
    });

    const form = input.form;
    if (form) {
      form.addEventListener('reset', function () {
        files = [];
        setTimeout(function () {
          render();
          showDropError(drop, '');
        }, 0);
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-upload-zone]').forEach(initUploadZone);
    document.querySelectorAll('[data-upload-drop]').forEach(initUploadDrop);
  });
})();