'use strict';

document.addEventListener('DOMContentLoaded', () => {
    initHeaderAndNav();
    initRevealAnimations();
    initPrintButtons();
    initBackToTop();
    initPublicationsFilter();
    initPatentsFilter();
    initAchievementsFilter();
    initContactForm();
});

function initHeaderAndNav() {
    const header = document.getElementById('site-header');
    const toggle = document.querySelector('.nav-toggle');
    const navLinks = document.getElementById('main-nav');

    if (header) {
        const handleScroll = () => {
            header.classList.toggle('scrolled', window.scrollY > 12);
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();
    }

    if (!toggle || !navLinks) {
        return;
    }

    const setMenuOpen = (isOpen) => {
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
        navLinks.classList.toggle('open', isOpen);
    };

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        setMenuOpen(!isOpen);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navLinks.classList.contains('open')) {
            setMenuOpen(false);
            toggle.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (
            navLinks.classList.contains('open') &&
            !navLinks.contains(event.target) &&
            !toggle.contains(event.target)
        ) {
            setMenuOpen(false);
        }
    });

    navLinks.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });
}

function initRevealAnimations() {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

function initPrintButtons() {
    document.querySelectorAll('[data-print-page]').forEach((button) => {
        button.addEventListener('click', () => {
            window.print();
        });
    });
}

function initBackToTop() {
    const button = document.getElementById('back-to-top');
    if (!button) {
        return;
    }

    const toggleVisibility = () => {
        button.hidden = window.scrollY < 320;
    };

    window.addEventListener('scroll', toggleVisibility, { passive: true });
    button.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    toggleVisibility();
}

function initPublicationsFilter() {
    const searchInput = document.getElementById('publication-search');
    const categorySelect = document.getElementById('publication-category');
    const yearSelect = document.getElementById('publication-year');
    const form = document.getElementById('publication-filter-form');
    const resetButtons = [
        document.getElementById('publication-reset'),
        document.getElementById('publication-empty-reset'),
    ].filter(Boolean);
    const cards = Array.from(document.querySelectorAll('.publication-card'));
    const countEl = document.getElementById('publication-count');
    const emptyEl = document.getElementById('publication-empty');

    if (!searchInput || !categorySelect || !yearSelect || !cards.length) {
        return;
    }

    // Check if the initial page was already server-filtered; only live-filter when all cards are present
    const updateView = () => {
        const query = searchInput.value.trim().toLowerCase();
        const category = categorySelect.value;
        const year = yearSelect.value;
        let visible = 0;

        cards.forEach((card) => {
            const haystack = (card.dataset.search || '').toLowerCase();
            const matchesQuery = query === '' || haystack.includes(query);
            const matchesCategory = category === 'all' || card.dataset.category === category;
            const matchesYear = year === 'all' || card.dataset.year === year;
            const show = matchesQuery && matchesCategory && matchesYear;
            card.hidden = !show;
            if (show) {
                card.classList.add('is-visible');
                visible += 1;
            }
        });

        if (countEl) {
            countEl.innerHTML = `Showing <strong>${visible}</strong> publication${visible === 1 ? '' : 's'}`;
        }
        if (emptyEl) {
            emptyEl.hidden = visible !== 0;
        }
    };

    const hasServerFilter = window.location.search.includes('q=') ||
        window.location.search.includes('category=') ||
        window.location.search.includes('year=');

    if (!hasServerFilter) {
        searchInput.addEventListener('input', updateView);
        categorySelect.addEventListener('change', updateView);
        yearSelect.addEventListener('change', updateView);

        if (form) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                updateView();
            });
        }

        resetButtons.forEach((btn) => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                searchInput.value = '';
                categorySelect.value = 'all';
                yearSelect.value = 'all';
                updateView();
            });
        });

        updateView();
    }
}

function initPatentsFilter() {
    const searchInput = document.getElementById('patent-search');
    const statusSelect = document.getElementById('patent-status');
    const form = document.getElementById('patent-filter-form');
    const resetButtons = [
        document.getElementById('patent-reset'),
        document.getElementById('patent-empty-reset'),
    ].filter(Boolean);
    const cards = Array.from(document.querySelectorAll('.patent-card'));
    const countEl = document.getElementById('patent-count');
    const emptyEl = document.getElementById('patent-empty');

    if (!searchInput || !statusSelect || !cards.length) {
        return;
    }

    const updateView = () => {
        const query = searchInput.value.trim().toLowerCase();
        const status = statusSelect.value;
        let visible = 0;

        cards.forEach((card) => {
            const haystack = (card.dataset.search || '').toLowerCase();
            const matchesQuery = query === '' || haystack.includes(query);
            const matchesStatus = status === 'all' || card.dataset.status === status;
            const show = matchesQuery && matchesStatus;
            card.hidden = !show;
            if (show) {
                card.classList.add('is-visible');
                visible += 1;
            }
        });

        if (countEl) {
            countEl.innerHTML = `Showing <strong>${visible}</strong> patent record${visible === 1 ? '' : 's'}`;
        }
        if (emptyEl) {
            emptyEl.hidden = visible !== 0;
        }
    };

    const hasServerFilter = window.location.search.includes('q=') ||
        window.location.search.includes('status=');

    if (!hasServerFilter) {
        searchInput.addEventListener('input', updateView);
        statusSelect.addEventListener('change', updateView);

        if (form) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                updateView();
            });
        }

        resetButtons.forEach((btn) => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                searchInput.value = '';
                statusSelect.value = 'all';
                updateView();
            });
        });

        updateView();
    }
}

function initAchievementsFilter() {
    const filterContainer = document.getElementById('achievement-filters');
    if (!filterContainer) {
        return;
    }

    const pills = Array.from(filterContainer.querySelectorAll('[data-achievement-filter]'));
    const timelineItems = Array.from(document.querySelectorAll('#achievement-timeline .ach-timeline-item'));
    const cards = Array.from(document.querySelectorAll('#achievement-cards .award-card'));
    const emptyEl = document.getElementById('achievement-empty');

    const hasServerFilter = window.location.search.includes('category=');
    if (hasServerFilter || !pills.length) {
        return;
    }

    pills.forEach((pill) => {
        pill.addEventListener('click', (event) => {
            event.preventDefault();
            const category = pill.dataset.achievementFilter || 'all';

            pills.forEach((p) => p.classList.toggle('active', p === pill));

            let visible = 0;
            const applyFilter = (items) => {
                items.forEach((item) => {
                    const show = category === 'all' || item.dataset.category === category;
                    item.hidden = !show;
                    if (show) {
                        item.classList.add('is-visible');
                    }
                });
            };

            applyFilter(timelineItems);
            applyFilter(cards);
            visible = timelineItems.filter((item) => !item.hidden).length;

            if (emptyEl) {
                emptyEl.hidden = visible !== 0;
            }
        });
    });
}

function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) {
        return;
    }

    const submitButton = document.getElementById('contact-submit');
    const messageField = document.getElementById('message');
    const counter = document.getElementById('message-counter');

    const updateCounter = () => {
        if (messageField && counter) {
            counter.textContent = `${messageField.value.length} / 2000`;
        }
    };

    if (messageField) {
        messageField.addEventListener('input', updateCounter);
        updateCounter();
    }

    const validators = {
        full_name: (value) => {
            const trimmed = value.trim();
            if (trimmed.length < 2 || trimmed.length > 100) {
                return 'Full Name must be between 2 and 100 characters.';
            }
            return '';
        },
        email: (value) => {
            const trimmed = value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmed)) {
                return 'Please enter a valid email address.';
            }
            return '';
        },
        phone: (value) => {
            const trimmed = value.trim();
            const digits = (trimmed.match(/[0-9]/g) || []).length;
            if (!/^[0-9+()\- ]{7,20}$/.test(trimmed) || digits < 7 || digits > 15) {
                return 'Enter a valid phone number containing 7 to 15 digits.';
            }
            return '';
        },
        subject: (value) => {
            const trimmed = value.trim();
            if (trimmed.length < 3 || trimmed.length > 150) {
                return 'Subject must be between 3 and 150 characters.';
            }
            return '';
        },
        message: (value) => {
            const trimmed = value.trim();
            if (trimmed.length < 10 || trimmed.length > 2000) {
                return 'Message must be between 10 and 2,000 characters.';
            }
            return '';
        },
    };

    const validateField = (name) => {
        const input = form.elements.namedItem(name);
        const errorEl = document.getElementById(`${name}-error`);
        if (!input || !errorEl || !validators[name]) {
            return true;
        }
        const error = validators[name](input.value);
        errorEl.textContent = error;
        input.classList.toggle('is-invalid', error !== '');
        input.classList.toggle('is-valid', error === '' && input.value.trim() !== '');
        return error === '';
    };

    Object.keys(validators).forEach((name) => {
        const input = form.elements.namedItem(name);
        if (input) {
            input.addEventListener('blur', () => validateField(name));
            input.addEventListener('input', () => {
                if (input.classList.contains('is-invalid')) {
                    validateField(name);
                }
            });
        }
    });

    form.addEventListener('submit', (event) => {
        let allValid = true;
        let firstInvalid = null;

        Object.keys(validators).forEach((name) => {
            const ok = validateField(name);
            if (!ok) {
                allValid = false;
                if (!firstInvalid) {
                    firstInvalid = form.elements.namedItem(name);
                }
            }
        });

        if (!allValid) {
            event.preventDefault();
            if (firstInvalid) {
                firstInvalid.focus();
            }
            return;
        }

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.style.opacity = '0.78';
        }
    });
}
