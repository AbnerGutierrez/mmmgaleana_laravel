import './bootstrap';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

if (document.body.classList.contains('landing-page') && !reducedMotion.matches && 'IntersectionObserver' in window) {
    const revealElements = document.querySelectorAll([
        '.welcome-about-heading', '.welcome-about-card', '.about-topic',
        '.motto-inner > *', '.story-row > :not(.section-anchor)',
        '#servicios .section-heading', '.schedule-grid > .schedule',
        '#contacto > *', '.location-inner > *',
        '.announcements-heading', '.announcement-card',
    ].map((selector) => `.landing-page ${selector}`).join(', '));

    const reveal = (element) => {
        element.classList.add('is-revealed');
        observer.unobserve(element);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) reveal(entry.target);
        });
    }, { threshold: 0, rootMargin: '0px 0px -32px 0px' });

    revealElements.forEach((element) => {
        // Stagger cards in each row without delaying entire sections.
        if (element.matches('.about-topic, .schedule, .announcement-card')) {
            const index = Array.from(element.parentElement.children).indexOf(element);
            element.style.setProperty('--reveal-delay', `${Math.min(index, 3) * 70}ms`);
        }

        element.classList.add('scroll-reveal');
        if (element.getBoundingClientRect().bottom <= 0) reveal(element);
        else observer.observe(element);
    });

    // Keyboard navigation must reveal content immediately, even before scrolling.
    document.addEventListener('focusin', (event) => {
        const element = event.target.closest('.scroll-reveal');
        if (element) {
            element.style.setProperty('--reveal-delay', '0ms');
            reveal(element);
        }
    });

    reducedMotion.addEventListener('change', ({ matches }) => {
        if (matches) {
            revealElements.forEach(reveal);
            observer.disconnect();
        }
    });
}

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
    let closing = false;

    const closeSiteMenu = async () => {
        if (!siteMenu.open || closing) return;

        closing = true;
        siteMenu.classList.add('is-closing');
        siteMenuTrigger.classList.remove('is-open');

        await Promise.allSettled(siteMenu.getAnimations().map((animation) => animation.finished));
        if (siteMenu.open) siteMenu.close();
    };

    siteMenuTrigger.addEventListener('click', () => {
        if (siteMenu.open) return;

        siteMenu.classList.remove('is-closing');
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
        if (outside || event.target.closest('[data-site-menu-close], a')) closeSiteMenu();
    });

    siteMenu.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeSiteMenu();
    });

    siteMenu.addEventListener('close', () => {
        closing = false;
        siteMenu.classList.remove('is-closing');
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

const imagePreview = document.getElementById('devotional-image-preview');

if (imagePreview && typeof imagePreview.showModal === 'function') {
    const photo = imagePreview.querySelector('.image-preview-photo');
    const title = imagePreview.querySelector('#image-preview-title');

    document.querySelectorAll('[data-image-preview]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            photo.src = trigger.href;
            photo.alt = trigger.querySelector('img').alt;
            title.textContent = trigger.dataset.imageTitle;
            imagePreview.showModal();
            document.body.classList.add('image-preview-open');
        });
    });

    imagePreview.querySelector('[data-image-preview-close]').addEventListener('click', () => imagePreview.close());
    imagePreview.addEventListener('click', (event) => {
        const bounds = imagePreview.getBoundingClientRect();
        if (event.target === imagePreview && (
            event.clientX < bounds.left || event.clientX > bounds.right ||
            event.clientY < bounds.top || event.clientY > bounds.bottom
        )) imagePreview.close();
    });
    imagePreview.addEventListener('close', () => {
        document.body.classList.remove('image-preview-open');
        photo.removeAttribute('src');
        photo.alt = '';
    });
}
