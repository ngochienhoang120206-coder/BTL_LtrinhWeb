// upload-preview.js — Khung kéo-thả upload ảnh & xem trước cục bộ (dùng chung toàn dự án)
// Hỗ trợ 2 chế độ độc lập:
//   1. [data-upload-zone] : Thay thế 1 ảnh xem trước có sẵn (đọc định dạng từ accept, hỗ trợ data-max-mb hoặc data-max-kb, hỗ trợ data-upload-sync)
//   2. [data-upload-drop] : Upload đơn/nhiều ảnh kèm danh sách thumbnail & nút xóa (JPG, PNG, WebP; giới hạn data-max-mb)
(function () {
  'use strict';

  const DEFAULT_SINGLE_ALLOWED = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];
  const MULTI_ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];
  const MIME_LABELS = {
    'image/jpeg': 'JPG',
    'image/png': 'PNG',
    'image/webp': 'WEBP',
    'image/svg+xml': 'SVG'
  };

  function formatSize(bytes) {
    return bytes >= 1048576 ? (bytes / 1048576).toFixed(2) + ' MB' : Math.round(bytes / 1024) + ' KB';
  }

  function resolveAllowedTypes(input) {
    const accept = (input.getAttribute('accept') || '').trim();
    if (!accept) return DEFAULT_SINGLE_ALLOWED;
    const parsed = accept.split(',').map(function (item) {
      return item.trim().toLowerCase();
    }).filter(function (item) {
      return item.indexOf('image/') === 0 && item !== 'image/*';
    });
    return parsed.length ? parsed : DEFAULT_SINGLE_ALLOWED;
  }

  function formatAllowedLabels(types) {
    return types.map(function (type) {
      return MIME_LABELS[type] || type.replace('image/', '').toUpperCase();
    }).join(', ');
  }

  /* --- Chế độ 1: Thay thế 1 ảnh trực tiếp ([data-upload-zone]) --- */
  function initUploadZone(zone) {
    const input = zone.querySelector('input[type="file"]');
    const previewImg = zone.querySelector('[data-upload-preview]');
    const metaEl = zone.querySelector('[data-upload-meta]');
    const errorEl = zone.querySelector('[data-upload-error]');
    const syncSelector = zone.getAttribute('data-upload-sync');

    if (!input) return;

    const allowedTypes = resolveAllowedTypes(input);
    const maxMbAttr = zone.getAttribute('data-max-mb');
    const maxKbAttr = zone.getAttribute('data-max-kb');
    const maxBytes = maxMbAttr
      ? Math.round(parseFloat(maxMbAttr) * 1048576)
      : (parseInt(maxKbAttr || '2048', 10) * 1024);
    const limitLabel = maxMbAttr
      ? parseFloat(maxMbAttr) + ' MB'
      : (parseInt(maxKbAttr || '2048', 10) + ' KB');

    const initialSrc = previewImg ? previewImg.getAttribute('src') : '';
    const initialAlt = previewImg ? previewImg.getAttribute('alt') : '';
    const initialMeta = metaEl ? metaEl.textContent : '';

    function setError(message) {
      if (errorEl) errorEl.textContent = message || '';
      zone.classList.toggle('is-invalid', Boolean(message));
    }

    function syncExternalPreviews(src, alt) {
      if (!syncSelector) return;
      document.querySelectorAll(syncSelector).forEach(function (img) {
        img.src = src;
        if (alt) img.alt = alt;
      });
    }

    function handleFile(file) {
      if (!file) return;
      setError('');

      if (allowedTypes.indexOf(file.type) === -1) {
        input.value = '';
        setError('Định dạng ảnh không hợp lệ. Chỉ chấp nhận ' + formatAllowedLabels(allowedTypes) + '.');
        return;
      }

      if (file.size > maxBytes) {
        input.value = '';
        setError('Dung lượng ảnh (' + formatSize(file.size) + ') vượt quá giới hạn tối đa ' + limitLabel + '.');
        return;
      }

      const reader = new FileReader();
      reader.onload = function (event) {
        if (!event.target || typeof event.target.result !== 'string') return;
        const dataUrl = event.target.result;
        const altText = 'Xem trước ' + file.name;

        if (previewImg) {
          previewImg.src = dataUrl;
          previewImg.alt = altText;
        }
        syncExternalPreviews(dataUrl, altText);

        if (metaEl) {
          metaEl.textContent = 'Đã chọn: ' + file.name + ' (' + formatSize(file.size) + ')';
        }

        zone.dispatchEvent(new CustomEvent('verde-sana:upload-preview', {
          bubbles: true,
          detail: { file: file, dataUrl: dataUrl }
        }));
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

    ['dragleave', 'dragend', 'drop'].forEach(function (type) {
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

    const form = input.form;
    if (form) {
      form.addEventListener('reset', function () {
        window.setTimeout(function () {
          setError('');
          if (previewImg && initialSrc) {
            previewImg.src = initialSrc;
            previewImg.alt = initialAlt;
            syncExternalPreviews(initialSrc, initialAlt);
          }
          if (metaEl) metaEl.textContent = initialMeta;
        }, 0);
      });
    }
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
        window.setTimeout(function () {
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