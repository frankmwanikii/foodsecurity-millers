const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function qs(selector, root = document) {
    return root.querySelector(selector);
}

function qsa(selector, root = document) {
    return [...root.querySelectorAll(selector)];
}

const header = qs('[data-header]');
const menuToggle = qs('[data-menu-toggle]');
const menuPanel = qs('[data-menu-panel]');
const productsToggles = qsa('[data-products-toggle]');
const productsMenus = qsa('[data-products-menu]');
const productsRoot = qs('[data-products]');
const canHover = window.matchMedia('(hover: hover) and (pointer: fine)');
let productsCloseTimer = 0;

function setMenu(open) {
    if (!menuToggle || !menuPanel) {
        return;
    }

    menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open && !menuPanel.open) {
        menuPanel.showModal();
    } else if (!open && menuPanel.open) {
        menuPanel.close();
    }
    document.body.classList.toggle('menu-open', open);
}

function setProducts(open) {
    window.clearTimeout(productsCloseTimer);
    productsToggles.forEach((toggle) => {
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    productsMenus.forEach((menu) => {
        menu.hidden = !open;
    });
}

function scheduleProductsClose() {
    window.clearTimeout(productsCloseTimer);
    productsCloseTimer = window.setTimeout(() => {
        setProducts(false);
    }, 120);
}

menuToggle?.addEventListener('click', () => {
    setMenu(menuToggle.getAttribute('aria-expanded') !== 'true');
});

qs('[data-menu-close]')?.addEventListener('click', () => setMenu(false));
menuPanel?.addEventListener('close', () => setMenu(false));
menuPanel?.addEventListener('click', (event) => {
    if (event.target === menuPanel) {
        setMenu(false);
    }
});
window.matchMedia('(min-width: 1100px)').addEventListener('change', () => setMenu(false));
window.addEventListener('pagehide', () => setMenu(false));

productsToggles.forEach((toggle) => {
    toggle.addEventListener('click', (event) => {
        event.preventDefault();
        const desktopToggle = Boolean(toggle.closest('[data-products]'));
        if (desktopToggle && canHover.matches && event.detail !== 0) {
            setProducts(true);
            return;
        }

        const open = toggle.getAttribute('aria-expanded') === 'true';
        setProducts(!open);
    });
});

productsRoot?.addEventListener('mouseenter', () => {
    if (canHover.matches) {
        setProducts(true);
    }
});

productsRoot?.addEventListener('mouseleave', () => {
    if (canHover.matches) {
        scheduleProductsClose();
    }
});

document.addEventListener('click', (event) => {
    if (productsMenus.every((menu) => menu.hidden)) {
        return;
    }

    if (!event.target.closest('[data-products], [data-products-toggle], [data-products-menu]')) {
        setProducts(false);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setMenu(false);
        setProducts(false);
    }
});

qsa('[data-faq]').forEach((item) => {
    const button = qs('button', item);
    const panel = qs('[data-faq-panel]', item);

    button?.addEventListener('click', () => {
        const open = button.getAttribute('aria-expanded') === 'true';
        qsa('[data-faq] button').forEach((other) => {
            other.setAttribute('aria-expanded', 'false');
            const otherPanel = qs('[data-faq-panel]', other.closest('[data-faq]'));
            if (otherPanel) {
                otherPanel.hidden = true;
            }
        });

        if (!open) {
            button.setAttribute('aria-expanded', 'true');
            if (panel) {
                panel.hidden = false;
            }
        }
    });
});

qsa('[data-footer-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        if (window.matchMedia('(min-width: 768px)').matches) {
            return;
        }

        const expanded = button.getAttribute('aria-expanded') === 'true';
        const panel = document.getElementById(button.getAttribute('aria-controls'));
        button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        if (panel) {
            panel.hidden = expanded;
        }
    });
});

function syncFooter() {
    const desktop = window.matchMedia('(min-width: 768px)').matches;
    qsa('[data-footer-toggle]').forEach((button) => {
        const panel = document.getElementById(button.getAttribute('aria-controls'));
        if (!panel) {
            return;
        }

        if (desktop) {
            button.setAttribute('aria-expanded', 'true');
            panel.hidden = false;
        } else if (button.getAttribute('aria-expanded') !== 'true') {
            panel.hidden = true;
        }
    });
}

window.addEventListener('resize', syncFooter);
syncFooter();

qsa('[data-feed-tab]').forEach((tab) => {
    tab.addEventListener('click', () => {
        const id = tab.getAttribute('data-feed-tab');
        qsa('[data-feed-tab]').forEach((other) => {
            const active = other === tab;
            other.setAttribute('aria-selected', active ? 'true' : 'false');
            other.classList.toggle('is-active', active);
        });
        qsa('[data-feed-panel]').forEach((panel) => {
            panel.hidden = panel.getAttribute('data-feed-panel') !== id;
        });
    });
});

if (!reducedMotion) {
    qs('[data-hero]')?.classList.add('is-ready');

    const slides = qsa('.hero-slide');
    let current = 0;

    if (slides.length > 1) {
        window.setInterval(() => {
            if (document.hidden) {
                return;
            }

            const next = (current + 1) % slides.length;
            slides.forEach((slide, index) => {
                slide.classList.toggle('is-leaving', index === current);
                slide.classList.toggle('is-active', index === next);
            });
            current = next;
        }, 3000);
    }
}

window.addEventListener('scroll', () => {
    header?.classList.toggle('is-scrolled', window.scrollY > 8);
}, { passive: true });
