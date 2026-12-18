const body = document.querySelector('body');
const menu = document.querySelector('.menu');
const toggle = document.querySelector('.menu-toggle');
const items = document.querySelectorAll('.menu-item');

// Toggle menu
if (toggle) {
  const setOpen = (open) => {
    body.classList.toggle('max-lg:overflow-hidden', open);
    menu.classList.toggle('menu-open', open);
    toggle.classList.toggle('menu-toggle-open', open);
    toggle.setAttribute('aria-expanded', open);
  };

  toggle.addEventListener('click', () => {
    window.scrollTo(0, 0);
    setOpen(!menu.classList.contains('menu-open'));
  });

  // Close the menu on Escape and return the focus to the toggle
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.classList.contains('menu-open')) {
      setOpen(false);
      toggle.focus();
    }
  });
}

// Toggle submenu items
items.forEach((item) => {
  // Don't focus items on a mouse click, because focus keeps the submenu open
  item.addEventListener('mousedown', (event) => event.preventDefault());

  const toggle = item.querySelector('.menu-item-toggle');

  if (toggle) {
    toggle.addEventListener('click', () => {
      const open = item.classList.toggle('menu-item-open');
      toggle.setAttribute('aria-expanded', open);
    });
  }
});
