import './bootstrap';

if (document.querySelector('[data-blog-editor]')) {
    import('./blog-editor').then(({ mountBlogEditors }) => mountBlogEditors()).catch(() => {
        document.querySelectorAll('[data-blog-editor]').forEach((root) => {
            root.querySelector('#blog-editor-help').textContent = 'Escribe tu contenido aquí. Puedes usar Markdown para darle formato.';
        });
    });
}

const siteMenu = document.getElementById('content-menu');
const siteMenuTrigger = document.querySelector('[data-site-menu-open]');

if (siteMenu && siteMenuTrigger) {
    siteMenuTrigger.addEventListener('click', () => {
        siteMenu.showModal();
        siteMenuTrigger.classList.add('is-open');
        siteMenuTrigger.setAttribute('aria-expanded', 'true');
        document.body.classList.add('drawer-open');
    });

    siteMenu.addEventListener('click', (event) => {
        const bounds = siteMenu.getBoundingClientRect();
        const outside = event.target === siteMenu && (
            event.clientX < bounds.left || event.clientX > bounds.right ||
            event.clientY < bounds.top || event.clientY > bounds.bottom
        );
        if (outside || event.target.closest('[data-site-menu-close], a')) siteMenu.close();
    });

    siteMenu.addEventListener('close', () => {
        siteMenuTrigger.classList.remove('is-open');
        siteMenuTrigger.setAttribute('aria-expanded', 'false');
        if (!document.querySelector('dialog[open]')) document.body.classList.remove('drawer-open');
    });
}

const mobileNavigation = window.matchMedia('(max-width: 800px)');

document.querySelectorAll('.drawer').forEach((drawer) => {
    const triggers = document.querySelectorAll(`[data-drawer-open="${drawer.id}"]`);

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            drawer.showModal();
            trigger.setAttribute('aria-expanded', 'true');
            document.body.classList.add('drawer-open');
        });
    });

    drawer.addEventListener('click', (event) => {
        const bounds = drawer.getBoundingClientRect();
        const outside = event.target === drawer && (
            event.clientX < bounds.left || event.clientX > bounds.right ||
            event.clientY < bounds.top || event.clientY > bounds.bottom
        );

        if (outside || event.target.closest('[data-drawer-close], a')) drawer.close();
    });

    drawer.addEventListener('close', () => {
        triggers.forEach((trigger) => trigger.setAttribute('aria-expanded', 'false'));
        if (!document.querySelector('.drawer[open]')) document.body.classList.remove('drawer-open');
    });

    mobileNavigation.addEventListener('change', ({ matches }) => {
        if (!matches && drawer.open) drawer.close();
    });
});

document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});
