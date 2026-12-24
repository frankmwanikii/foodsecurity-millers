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

const partnerForm = qs('[data-partner-form]');

if (partnerForm) {
    const countyField = qs('#county', partnerForm);
    const wardField = qs('#ward', partnerForm);
    const locationData = qs('#kenya-locations', partnerForm);

    function fillPartnerAreas(keepValue) {
        if (!countyField || !wardField || !locationData) {
            return;
        }

        const locations = JSON.parse(locationData.textContent);
        const county = countyField.value;
        const previous = keepValue ? wardField.value : '';
        const constituencies = locations[county] || {};

        wardField.innerHTML = '';
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = county ? 'Choose an area' : 'Choose a county first';
        wardField.append(placeholder);

        Object.entries(constituencies).forEach(([constituency, wards]) => {
            const group = document.createElement('optgroup');
            group.label = constituency;
            wards.forEach((ward) => {
                const option = document.createElement('option');
                option.value = constituency + '|' + ward;
                option.textContent = ward;
                group.append(option);
            });
            wardField.append(group);
        });

        wardField.disabled = county === '';
        wardField.value = previous && [...wardField.options].some((option) => option.value === previous) ? previous : '';
    }

    if (countyField && wardField) {
        fillPartnerAreas(true);
        countyField.addEventListener('change', () => {
            fillPartnerAreas(false);
            if (wardField.dataset.touched === 'true') {
                validatePartnerField(wardField);
            }
        });
    }

    const partnerFields = qsa('input, select, textarea', partnerForm).filter((field) => field.name !== 'g-recaptcha-response');

    function partnerFieldError(field) {
        const value = field.value.trim();

        if (field.required && value === '') {
            if (field.name === 'partner_type') {
                return 'Choose how you want to partner.';
            }

            if (field.name === 'county') {
                return 'Choose your county.';
            }

            if (field.name === 'ward') {
                return 'Choose your area.';
            }

            return 'This field is required.';
        }

        if (field.name === 'email' && value !== '' && !field.validity.valid) {
            return 'Enter a valid email address.';
        }

        if (field.maxLength > 0 && field.value.length > field.maxLength) {
            return 'This field is too long.';
        }

        return '';
    }

    function setPartnerFieldState(field, message) {
        const error = document.getElementById(field.id + '_error');

        if (message) {
            field.setAttribute('aria-invalid', 'true');
            field.setAttribute('aria-describedby', field.id + '_error');
            if (error) {
                error.classList.remove('is-empty');
                error.textContent = message;
            }
            return;
        }

        field.removeAttribute('aria-invalid');
        field.removeAttribute('aria-describedby');
        if (error) {
            error.classList.add('is-empty');
            error.textContent = '';
        }
    }

    function validatePartnerField(field) {
        const message = partnerFieldError(field);
        setPartnerFieldState(field, message);
        return message === '';
    }

    partnerFields.forEach((field) => {
        const markTouchedAndValidate = () => {
            field.dataset.touched = 'true';
            validatePartnerField(field);
        };

        field.addEventListener('input', markTouchedAndValidate);
        field.addEventListener('change', markTouchedAndValidate);
        field.addEventListener('blur', markTouchedAndValidate);
    });

    partnerForm.addEventListener('submit', (event) => {
        let firstInvalid = null;

        partnerFields.forEach((field) => {
            field.dataset.touched = 'true';
            if (!validatePartnerField(field) && !firstInvalid) {
                firstInvalid = field;
            }
        });

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });
}

const galleryTools = qs('[data-gallery-tools]');

if (galleryTools) {
    const sortField = qs('select[name="sort"]', galleryTools);

    sortField?.addEventListener('change', () => {
        galleryTools.requestSubmit();
    });
}

const photoBoard = qs('.media-gallery.gallery-board');

const layoutPhotoBoard = () => {
    if (!photoBoard || photoBoard.classList.contains('gallery-mosaic')) {
        return;
    }

    const pins = qsa('.gallery-pin', photoBoard);

    if (pins.length === 0) {
        return;
    }

    const width = photoBoard.clientWidth;
    const cols = width >= 1100 ? 4 : width >= 768 ? 3 : 2;
    const gap = width >= 768 ? 14 : 11;
    const colWidth = (width - gap * (cols - 1)) / cols;
    const heights = Array(cols).fill(0);

    photoBoard.classList.add('is-masonry');

    pins.forEach((pin) => {
        pin.style.width = `${colWidth}px`;
        const col = heights.indexOf(Math.min(...heights));
        pin.style.left = `${col * (colWidth + gap)}px`;
        pin.style.top = `${heights[col]}px`;
        heights[col] += pin.offsetHeight + gap;
    });

    photoBoard.style.height = `${Math.max(0, ...heights) - gap}px`;
};

if (photoBoard) {
    qsa('img', photoBoard).forEach((img) => {
        if (!img.complete) {
            img.addEventListener('load', layoutPhotoBoard);
        }
    });
    window.addEventListener('resize', layoutPhotoBoard);
    layoutPhotoBoard();
}

const galleryRoot = qs('.media-gallery');
const galleryPages = qs('.gallery-pages');
const galleryMobileQuery = window.matchMedia('(max-width: 767px)');

const layoutMediaGallery = () => {
    if (!galleryRoot || !galleryRoot.classList.contains('gallery-mosaic')) {
        return;
    }

    const tiles = qsa('.gallery-tile', galleryRoot);
    const mobile = galleryMobileQuery.matches;
    const perPage = mobile ? 8 : 7;
    const lastPage = Math.max(1, Math.ceil(tiles.length / perPage));
    const params = new URLSearchParams(window.location.search);
    let page = Math.max(1, Number(params.get('page') || 1));

    if (page > lastPage) {
        page = lastPage;
    }

    const start = (page - 1) * perPage;
    const end = start + perPage;
    const pageCount = Math.min(end, tiles.length) - start;

    tiles.forEach((tile, index) => {
        const visible = index >= start && index < end;
        tile.hidden = !visible;
        tile.classList.toggle('gallery-tile-span', !mobile && visible && (index === start || (pageCount === 7 && index === start + 6)));
    });

    if (!galleryPages) {
        return;
    }

    galleryPages.hidden = lastPage < 2;

    const current = qs('[aria-current="page"]', galleryPages);
    if (current) {
        current.textContent = String(page);
    }
};

if (galleryRoot) {
    layoutMediaGallery();
    galleryMobileQuery.addEventListener('change', layoutMediaGallery);
}

const lightbox = qs('[data-lightbox]');
const galleryData = qs('#gallery-photos');

if (galleryRoot && lightbox && galleryData) {
    const photos = JSON.parse(galleryData.textContent || '[]');
    const lightboxImage = qs('[data-lightbox-image]', lightbox);
    const lightboxCount = qs('[data-lightbox-count]', lightbox);
    const closeButton = qs('[data-lightbox-close]', lightbox);
    let currentIndex = 0;
    let opener = null;

    const showPhoto = (index) => {
        currentIndex = (index + photos.length) % photos.length;
        const photo = photos[currentIndex];
        lightboxImage.src = photo.src;
        lightboxImage.alt = photo.alt;
        lightboxImage.width = photo.width;
        lightboxImage.height = photo.height;
        lightboxCount.textContent = `${currentIndex + 1} of ${photos.length}`;
    };

    galleryRoot.addEventListener('click', (event) => {
        const link = event.target.closest('[data-gallery-open]');
        if (!link || photos.length === 0) {
            return;
        }

        event.preventDefault();
        opener = link;
        showPhoto(Number(link.dataset.galleryIndex || 0));
        lightbox.showModal();
        closeButton.focus();
    });

    qs('[data-lightbox-close]', lightbox).addEventListener('click', () => lightbox.close());
    qs('[data-lightbox-prev]', lightbox).addEventListener('click', () => showPhoto(currentIndex - 1));
    qs('[data-lightbox-next]', lightbox).addEventListener('click', () => showPhoto(currentIndex + 1));

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            lightbox.close();
        }
    });

    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            lightbox.close();
        }

        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            showPhoto(currentIndex - 1);
        }

        if (event.key === 'ArrowRight') {
            event.preventDefault();
            showPhoto(currentIndex + 1);
        }
    });

    lightbox.addEventListener('close', () => {
        opener?.focus();
    });
}

const ajaxForms = qsa('.contact-form, .partner-form, .newsletter');
let toastTimer = 0;

function toastNode() {
    let toast = qs('.toast');

    if (toast) {
        return toast;
    }

    toast = document.createElement('div');
    toast.className = 'toast';
    toast.hidden = true;
    toast.innerHTML = '<div class="toast-row"><p class="toast-message" role="status"></p><button class="toast-close" type="button" aria-label="Close">×</button></div><span class="toast-progress" aria-hidden="true"></span>';
    document.body.appendChild(toast);
    qs('.toast-close', toast).addEventListener('click', hideToast);

    return toast;
}

function hideToast() {
    const toast = qs('.toast');
    window.clearTimeout(toastTimer);
    if (toast) {
        toast.hidden = true;
    }
}

function showSuccessToast(message) {
    const toast = toastNode();
    const progress = qs('.toast-progress', toast);
    qs('.toast-message', toast).textContent = message;
    toast.hidden = false;
    progress.style.animation = 'none';
    progress.offsetWidth;
    progress.style.animation = '';
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(hideToast, 5000);
}

function clearFormErrors(form) {
    qsa('[aria-invalid="true"]', form).forEach((field) => {
        field.removeAttribute('aria-invalid');
    });
    qsa('.field-error', form).forEach((error) => {
        error.textContent = '';
        error.classList.add('is-empty');
    });
}

function setFormError(form, name, message) {
    const field = qs('[name="' + name + '"]', form);
    let error = field?.id ? document.getElementById(field.id + '_error') : null;

    if (!error && name === 'g-recaptcha-response') {
        error = qs('#recaptcha_error', form);
        if (!error) {
            error = document.createElement('p');
            error.className = 'field-error';
            error.id = 'recaptcha_error';
            qs('.recaptcha-field', form)?.appendChild(error);
        }
    }

    if (!error && field) {
        error = document.createElement('p');
        error.className = 'field-error';
        field.insertAdjacentElement('afterend', error);
    }

    if (field) {
        field.setAttribute('aria-invalid', 'true');
    }

    if (error) {
        error.textContent = message;
        error.classList.remove('is-empty');
    }

    return field;
}

function resetRecaptcha(form) {
    const widget = qs('[data-recaptcha]', form);
    if (!widget || !window.grecaptcha) {
        return;
    }

    const widgets = qsa('[data-recaptcha]');
    const index = widgets.indexOf(widget);
    if (index >= 0) {
        window.grecaptcha.reset(index);
    }
}

ajaxForms.forEach((form) => {
    form.addEventListener('submit', async (event) => {
        if (event.defaultPrevented) {
            return;
        }

        event.preventDefault();
        clearFormErrors(form);

        const button = qs('[type="submit"]', form);
        if (button) {
            button.disabled = true;
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });
            const payload = await response.json().catch(() => ({}));

            if (response.status === 422) {
                const errors = payload.errors || {};
                let firstInvalid = null;
                Object.keys(errors).forEach((name) => {
                    const field = setFormError(form, name, errors[name][0]);
                    if (!firstInvalid && field) {
                        firstInvalid = field;
                    }
                });
                resetRecaptcha(form);
                firstInvalid?.focus();
                return;
            }

            if (!response.ok || !payload.message) {
                setFormError(form, 'g-recaptcha-response', 'Something went wrong. Please try again.');
                resetRecaptcha(form);
                return;
            }

            form.reset();
            resetRecaptcha(form);
            showSuccessToast(payload.message);
        } catch (error) {
            setFormError(form, 'g-recaptcha-response', 'Something went wrong. Please try again.');
        } finally {
            if (button) {
                button.disabled = false;
            }
        }
    });
});
