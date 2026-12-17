import './bootstrap';

document.addEventListener('error', (event) => {
    if (event.target instanceof HTMLImageElement) event.target.hidden = true;
}, true);

document.querySelectorAll('img[src]').forEach((image) => {
    if (image.complete && image.naturalWidth === 0) image.hidden = true;
});

const menuButton = document.querySelector('#menuBtn');
const mobileMenu = document.querySelector('#mobileMenu');

menuButton?.addEventListener('click', () => {
    const open = mobileMenu?.classList.toggle('hidden') === false;
    menuButton.setAttribute('aria-expanded', String(open));
});

document.querySelectorAll('[data-acc]').forEach((accordion) => {
    const button = accordion.querySelector('button');
    const body = accordion.querySelector('[data-acc-body]');

    button?.addEventListener('click', () => {
        const open = body?.classList.toggle('hidden') === false;
        button.setAttribute('aria-expanded', String(open));
        button.querySelector('svg')?.classList.toggle('rotate-180', open);
    });
});

const dropdowns = [...document.querySelectorAll('[data-drop]')];

const closeDropdowns = (except = null) => {
    dropdowns.forEach((dropdown) => {
        if (dropdown === except) return;
        dropdown.classList.remove('is-open');
        dropdown.querySelector('button')?.setAttribute('aria-expanded', 'false');
    });
};

dropdowns.forEach((dropdown) => {
    const button = dropdown.querySelector('button');

    button?.addEventListener('click', (event) => {
        event.stopPropagation();
        const open = !dropdown.classList.contains('is-open');
        closeDropdowns(dropdown);
        dropdown.classList.toggle('is-open', open);
        button.setAttribute('aria-expanded', String(open));
    });
});

document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-drop]')) closeDropdowns();
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeDropdowns();
});
