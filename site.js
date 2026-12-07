const menuToggle = document.querySelector('.menu-toggle');
const siteNav = document.querySelector('#site-nav');
const menuIcon = menuToggle.querySelector('use');

document.documentElement.classList.add('js');

function setMenuOpen(open) {
  menuToggle.setAttribute('aria-expanded', String(open));
  menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  menuIcon.setAttribute('href', open ? '#i-close' : '#i-menu');
}

menuToggle.addEventListener('click', () => {
  setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
});

siteNav.addEventListener('click', (event) => {
  if (event.target.closest('a')) setMenuOpen(false);
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
    setMenuOpen(false);
    menuToggle.focus();
  }
});

function updateNavigation() {
  const target = window.location.hash || '#home';
  siteNav.querySelectorAll('a').forEach((link) => {
    if (link.hash === target) link.setAttribute('aria-current', 'location');
    else link.removeAttribute('aria-current');
  });
}

window.addEventListener('hashchange', updateNavigation);
updateNavigation();

const form = document.querySelector('#quote-form');
const result = document.querySelector('#enquiry-result');

document.querySelectorAll('[data-product]').forEach((link) => {
  link.addEventListener('click', (event) => {
    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    form.elements.product.value = link.dataset.product;
    form.dispatchEvent(new Event('input'));
    window.location.hash = 'contact';
  });
});

if (result) {
  const preview = result.querySelector('#enquiry-preview');
  const status = result.querySelector('#form-status');
  const copy = result.querySelector('#copy-enquiry');

  preview.focus();
  form.addEventListener('input', () => {
    result.hidden = true;
  });

  copy.hidden = false;
  copy.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(preview.value);
      status.textContent = 'Enquiry copied.';
    } catch {
      preview.focus();
      preview.select();
      status.textContent = 'Enquiry selected. Use your device’s copy command.';
    }
  });
}
