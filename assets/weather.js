'use strict';

const adminPage = document.querySelector('.gpxrw-admin-page');
const palettes = adminPage ? JSON.parse(adminPage.dataset.gpxrwPalettes || '{}') : {};
const colorNames = Object.keys(palettes.light || {});

const setThemeColors = (form, theme) => {
  const colors = theme === '' && form.matches('[data-gpxrw-generator]')
    ? JSON.parse(form.dataset.gpxrwDefaults || '{}') : palettes[theme];
  if (!colors) return;
  for (const name of colorNames) {
    const hex = form.querySelector(`[name="${name}"], [name="gpxrw_settings[${name}]"]`);
    if (!hex) continue;
    if (!colors[name]) continue;
    hex.value = colors[name].toUpperCase();
    hex.closest('.gpxrw-color-row').querySelector('[data-gpxrw-color-picker]').value = hex.value;
  }
};

for (const form of document.querySelectorAll('[data-gpxrw-generator],[data-gpxrw-settings]')) {
  const theme = form.querySelector('[name="theme"], [name="gpxrw_settings[theme]"]');
  if (!theme) continue;
  if (!form.matches('[data-gpxrw-generator]')) {
    theme.addEventListener('change', () => setThemeColors(form, theme.value));
  }
  for (const row of form.querySelectorAll('.gpxrw-color-row')) {
    row.querySelector('[data-gpxrw-color-hex]').addEventListener('input', () => { theme.value = 'custom'; });
  }
}

for (const row of document.querySelectorAll('.gpxrw-color-row')) {
  const picker = row.querySelector('[data-gpxrw-color-picker]');
  const hex = row.querySelector('[data-gpxrw-color-hex]');
  picker.addEventListener('input', () => {
    hex.value = picker.value.toUpperCase();
    hex.dispatchEvent(new Event('input', {bubbles: true}));
  });
  hex.addEventListener('input', () => {
    if (/^#[0-9a-f]{6}$/i.test(hex.value)) picker.value = hex.value;
  });
}

for (const form of document.querySelectorAll('[data-gpxrw-generator]')) {
  const block = form.closest('.gpxrw-admin');
  const shortcode = form.querySelector('[data-gpxrw-code]');
  const copy = form.querySelector('[data-gpxrw-copy]');
  const reset = block.querySelector('[data-gpxrw-generator-reset]');
  const status = form.querySelector('[data-gpxrw-copy-status]');
  const preview = block.querySelector('[data-gpxrw-preview]');
  const previewStatus = block.querySelector('[data-gpxrw-preview-status]');
  const width = block.querySelector('[data-gpxrw-preview-width]');
  const theme = form.elements.namedItem('theme');
  let defaults = JSON.parse(form.dataset.gpxrwDefaults || '{}');
  const errors = JSON.parse(form.dataset.gpxrwMessages || '{}');
  const storageKey = 'gpxrw-generator-v3:' + window.location.pathname;
  let timer;
  let request;
  let revision = 0;
  let previewAttrs = new Map();
  let previewSimulation = null;
  try {
    const saved = JSON.parse(sessionStorage.getItem(storageKey) || '{}');
    if (saved.baseline === JSON.stringify(defaults) && saved.values) {
      for (const [key, value] of Object.entries(saved.values)) {
        const control = form.elements.namedItem(key);
        if (control && typeof value === 'string') control.value = value;
      }
    }
    for (const row of form.querySelectorAll('.gpxrw-color-row')) {
      const hex = row.querySelector('[data-gpxrw-color-hex]');
      row.querySelector('[data-gpxrw-color-picker]').value = /^#[0-9a-f]{6}$/i.test(hex.value) ? hex.value : defaults[hex.name];
    }
  } catch (error) { /* Session storage may be unavailable. */ }

  const renderPreview = async (data, current) => {
    request = new AbortController();
    const payload = new FormData();
    payload.set('action', 'gpxrw_preview');
    payload.set('nonce', form.dataset.gpxrwPreviewNonce);
    for (const [key, value] of data.entries()) payload.set(key, value);
    if (previewSimulation) {
      for (const key of ['date', 'start', 'speed']) {
        const field = 'gpxrw_' + key;
        if (previewSimulation.has(field)) payload.set(field, previewSimulation.get(field));
      }
    }
    try {
      const response = await fetch(form.dataset.gpxrwPreviewUrl, {
        method: 'POST', credentials: 'same-origin', body: payload, signal: request.signal,
      });
      const result = await response.json();
      if (current !== revision) return;
      if (!response.ok || !result.success || !result.data?.html) throw new Error(errors.preview_unavailable);
      preview.innerHTML = result.data.html;
      previewStatus.textContent = 'Aperçu du rendu réel du shortcode.';
      if (preview.querySelector('[data-gpxrw-history-pending]')) {
        setTimeout(() => {
          if (current === revision && preview.querySelector('[data-gpxrw-history-pending]')) {
            renderPreview(data, current);
          }
        }, 5000);
      }
    } catch (error) {
      if (error.name === 'AbortError' || current !== revision) return;
      preview.replaceChildren();
      previewStatus.textContent = error.message === errors.preview_unavailable ? errors.preview_unavailable : errors.preview_failed;
    }
  };

  const update = () => {
    const data = new FormData(form);
    const attrs = Array.from(data.entries()).filter(([key, value]) => value !== '' &&
      (key === 'gpx' || String(defaults[key] ?? '') !== String(value)) &&
      (data.get('theme') === 'custom' || !colorNames.includes(key)));
    const valid = attrs.every(([, value]) => !/["\[\]]/.test(value));
    previewAttrs = new Map(attrs);
    previewSimulation = null;
    shortcode.value = valid ? '[gpxweather' + attrs.map(([key, value]) => ' ' + key + '="' + value + '"').join('') + ']' : '';
    copy.disabled = !valid || !data.get('gpx');
    status.textContent = valid ? '' : errors.shortcode_invalid;
    try { sessionStorage.setItem(storageKey, JSON.stringify({baseline: JSON.stringify(defaults), values: Object.fromEntries(data.entries())})); } catch (error) { /* Optional persistence. */ }
    clearTimeout(timer);
    if (request) request.abort();
    const current = ++revision;
    if (!valid || !data.get('gpx')) {
      preview.replaceChildren();
      previewStatus.textContent = valid ? 'Saisissez une URL GPX pour afficher le rendu réel du shortcode.' : errors.preview_input_invalid;
      return;
    }
    previewStatus.textContent = 'Actualisation de l’aperçu…';
    timer = setTimeout(() => renderPreview(previewAttrs, current), 650);
  };
  const loadDefaults = async () => {
    const payload = new FormData();
    payload.set('action', 'gpxrw_generator_defaults');
    payload.set('nonce', form.dataset.gpxrwPreviewNonce);
    const response = await fetch(form.dataset.gpxrwPreviewUrl, {
      method: 'POST', credentials: 'same-origin', body: payload,
    });
    const result = await response.json();
    if (!response.ok || !result.success || !result.data?.defaults) throw new Error('Réglages globaux indisponibles. Réessayez.');
    const previous = defaults;
    defaults = result.data.defaults;
    form.dataset.gpxrwDefaults = JSON.stringify(defaults);
    return previous;
  };
  theme.addEventListener('change', async () => {
    if (theme.value === '') {
      status.textContent = 'Chargement des réglages globaux…';
      try {
        const previous = await loadDefaults();
        if (theme.value !== '') { update(); return; }
        for (const control of form.elements) {
          if (!control.name || control.name === 'theme' || colorNames.includes(control.name) ||
              ['gpx','date','duration','pauses'].includes(control.name)) continue;
          if (String(control.value) === String(previous[control.name] ?? '')) {
            control.value = String(defaults[control.name] ?? '');
          }
        }
        setThemeColors(form, '');
        update();
      } catch (error) {
        status.textContent = 'Réglages globaux indisponibles. Réessayez.';
      }
      return;
    }
    setThemeColors(form, theme.value);
    update();
  });
  form.addEventListener('input', event => { if (event.target !== theme) update(); });
  form.addEventListener('change', event => { if (event.target !== theme) update(); });
  form.addEventListener('submit', event => event.preventDefault());
  const updatePreviewSimulation = simForm => {
    previewSimulation = new Map(new FormData(simForm).entries());
    clearTimeout(timer);
    if (request) request.abort();
    const current = ++revision;
    previewStatus.textContent = 'Actualisation de l’aperçu…';
    renderPreview(previewAttrs, current);
  };
  preview.addEventListener('change', event => {
    const simForm = event.target.closest('form[data-gpxrw-auto-submit]');
    if (simForm) updatePreviewSimulation(simForm);
  });
  preview.addEventListener('submit', event => {
    event.preventDefault();
    if (event.target.matches('form[data-gpxrw-auto-submit]')) updatePreviewSimulation(event.target);
  });
  preview.addEventListener('click', event => {
    if (event.target.closest('a')) event.preventDefault();
  });
  width.addEventListener('change', () => preview.classList.toggle('is-narrow', width.value === 'narrow'));
  reset.addEventListener('click', async () => {
    reset.disabled = true;
    status.textContent = 'Chargement des réglages globaux…';
    try {
      await loadDefaults();
    } catch (error) {
      status.textContent = 'Réglages globaux indisponibles. Réessayez.';
      reset.disabled = false;
      return;
    }
    form.reset();
    for (const control of form.elements) {
      if (!control.name) continue;
      control.value = ['gpx','date','duration','pauses'].includes(control.name) ? '' : (defaults[control.name] ?? '');
    }
    for (const row of form.querySelectorAll('.gpxrw-color-row')) {
      const hex = row.querySelector('[data-gpxrw-color-hex]');
      row.querySelector('[data-gpxrw-color-picker]').value = hex.value;
    }
    try { sessionStorage.removeItem(storageKey); } catch (error) { /* Optional persistence. */ }
    update();
    status.textContent = 'Générateur réinitialisé.';
    reset.disabled = false;
  });
  copy.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(shortcode.value);
      status.textContent = 'Code court copié.';
    } catch (error) {
      shortcode.focus();
      shortcode.select();
      status.textContent = errors.copy_failed;
    }
  });
  update();
}

document.addEventListener('pointermove', event => {
  const figure = event.target.closest?.('[data-gpxrw-chart-points]');
  if (!figure) return;
  const svg = figure.querySelector('svg');
  const rect = svg.getBoundingClientRect();
  const x = 320 * (event.clientX - rect.left) / rect.width;
  const points = JSON.parse(figure.dataset.gpxrwChartPoints || '[]');
  if (!points.length) return;
  const point = points.reduce((nearest, item) => Math.abs(item.x - x) < Math.abs(nearest.x - x) ? item : nearest);
  const guide = figure.querySelector('.gpxrw-chart-guide');
  guide.setAttribute('x1', point.x);
  guide.setAttribute('x2', point.x);
  guide.hidden = false;
  const tooltip = figure.querySelector('.gpxrw-chart-tooltip');
  tooltip.replaceChildren();
  for (const value of [point.time, ...point.values]) {
    const line = document.createElement('span');
    line.textContent = value;
    tooltip.append(line);
  }
  tooltip.hidden = false;
  tooltip.style.left = `${Math.max(0, Math.min(figure.clientWidth - tooltip.offsetWidth, (point.x / 320) * rect.width))}px`;
});

document.addEventListener('pointerout', event => {
  const figure = event.target.closest?.('[data-gpxrw-chart-points]');
  if (!figure || figure.contains(event.relatedTarget)) return;
  figure.querySelector('.gpxrw-chart-guide').hidden = true;
  figure.querySelector('.gpxrw-chart-tooltip').hidden = true;
});

for (const form of document.querySelectorAll('[data-gpxrw-auto-submit]')) {
  for (const control of form.querySelectorAll('select,input:not([type="hidden"])')) {
    control.addEventListener('change', () => form.requestSubmit());
  }
}

for (const section of document.querySelectorAll('.gpxrw')) {
  if (!section.querySelector('[data-gpxrw-history-pending]')) continue;
  let attempts = 0;
  const refreshHistory = async () => {
    if (!section.isConnected || ++attempts > 60) return;
    try {
      const response = await fetch(window.location.href, {credentials: 'same-origin', cache: 'no-store'});
      if (response.ok) {
        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        const current = [...section.querySelectorAll('.gpxrw-history')];
        const updatedSection = page.getElementById(section.id);
        const updated = updatedSection ? [...updatedSection.querySelectorAll('.gpxrw-history')] : [];
        current.forEach((element, index) => {
          if (updated[index]) element.replaceWith(updated[index]);
        });
      }
    } catch (error) { /* The next refresh may succeed. */ }
    if (section.querySelector('[data-gpxrw-history-pending]')) setTimeout(refreshHistory, 5000);
  };
  setTimeout(refreshHistory, 5000);
}
