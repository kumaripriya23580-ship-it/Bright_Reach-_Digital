const menuButton = document.querySelector('.menu-toggle');
const nav = document.querySelector('.main-nav');
if (menuButton && nav) {
  menuButton.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    menuButton.setAttribute('aria-expanded', String(open));
  });
}
document.querySelectorAll('.inquiry-form').forEach((form) => {
  form.addEventListener('submit', (event) => {
    const required = form.querySelectorAll('[required]');
    let valid = true;
    required.forEach((field) => {
      field.classList.remove('invalid');
      if (!field.value.trim() || (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim()))) {
        field.classList.add('invalid');
        valid = false;
      }
    });
    if (!valid) {
      event.preventDefault();
      const firstInvalid = form.querySelector('.invalid');
      if (firstInvalid) firstInvalid.focus();
    }
  });
});
