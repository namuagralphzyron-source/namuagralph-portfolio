const body = document.body;
const menuToggle = document.querySelector('.menu-toggle');
const navPanel = document.querySelector('.nav-panel');
const backdrop = document.querySelector('[data-close-menu]');
const navLinks = Array.from(document.querySelectorAll('.nav-link'));
const sections = navLinks
    .map((link) => document.querySelector(link.getAttribute('href')))
    .filter(Boolean);
const header = document.querySelector('.site-header');
const galleryModals = Array.from(document.querySelectorAll('.gallery-modal'));
const galleryOpenButtons = Array.from(document.querySelectorAll('[data-gallery-open]'));
const galleryCloseButtons = Array.from(document.querySelectorAll('[data-gallery-close]'));
let lastGalleryOpenButton;
let ticking = false;
let activeLockTimer;
let lockedSectionId;

function setActiveLink(sectionId) {
    navLinks.forEach((link) => {
        const isActive = link.getAttribute('href') === `#${sectionId}`;
        link.classList.toggle('active', isActive);
        if (isActive) {
            link.setAttribute('aria-current', 'true');
        } else {
            link.removeAttribute('aria-current');
        }
    });
}

function closeMenu() {
    body.classList.remove('menu-open');
    menuToggle?.setAttribute('aria-expanded', 'false');
    if (navPanel) {
        navPanel.style.transform = '';
    }
}

function openGallery(galleryId, opener) {
    const galleryModal = document.getElementById(galleryId);

    if (!galleryModal) {
        return;
    }

    lastGalleryOpenButton = opener;
    body.classList.add('gallery-open');
    galleryModal.classList.add('open');
    galleryModal.setAttribute('aria-hidden', 'false');
    galleryModal.querySelector('[data-gallery-close]')?.focus();
}

function closeGallery() {
    body.classList.remove('gallery-open');
    galleryModals.forEach((galleryModal) => {
        galleryModal.classList.remove('open');
        galleryModal.setAttribute('aria-hidden', 'true');
    });
    lastGalleryOpenButton?.focus();
}

function updateActiveSection() {
    if (lockedSectionId) {
        setActiveLink(lockedSectionId);
        return;
    }

    const headerOffset = header?.offsetHeight ?? 0;
    const activationLine = headerOffset + (window.innerHeight - headerOffset) * 0.42;
    const currentSection = sections.find((section, index) => {
        const nextSection = sections[index + 1];
        const sectionTop = section.getBoundingClientRect().top;
        const nextSectionTop = nextSection?.getBoundingClientRect().top ?? Number.POSITIVE_INFINITY;

        return sectionTop <= activationLine && nextSectionTop > activationLine;
    }) ?? sections[0];

    if (currentSection) {
        setActiveLink(currentSection.id);
    }
}

function requestActiveSectionUpdate() {
    if (ticking) {
        return;
    }

    window.requestAnimationFrame(() => {
        updateActiveSection();
        ticking = false;
    });
    ticking = true;
}

function lockActiveSection(sectionId) {
    lockedSectionId = sectionId;
    window.clearTimeout(activeLockTimer);
    activeLockTimer = window.setTimeout(() => {
        activeLockTimer = undefined;
        lockedSectionId = undefined;
        updateActiveSection();
    }, 1800);

    setActiveLink(sectionId);
}

function unlockActiveSection(sectionId) {
    if (lockedSectionId !== sectionId) {
        return;
    }

    window.clearTimeout(activeLockTimer);
    activeLockTimer = undefined;
    lockedSectionId = undefined;
    updateActiveSection();
}

function scrollToSection(section) {
    const headerOffset = (header?.offsetHeight ?? 0) + 18;
    const targetTop = section.id === 'about' ? 0 : section.offsetTop - headerOffset;

    window.scrollTo({
        top: Math.max(0, targetTop),
        behavior: 'smooth',
    });
}

menuToggle?.addEventListener('click', () => {
    const willOpen = !body.classList.contains('menu-open');
    body.classList.toggle('menu-open', willOpen);
    menuToggle.setAttribute('aria-expanded', String(willOpen));
    if (navPanel) {
        navPanel.style.transform = willOpen ? 'translateX(0)' : '';
    }
});

backdrop?.addEventListener('click', closeMenu);
document.addEventListener('click', (event) => {
    if (!body.classList.contains('menu-open')) {
        return;
    }

    const target = event.target;
    const clickedInsideMenu = navPanel?.contains(target);
    const clickedToggle = menuToggle?.contains(target);

    if (!clickedInsideMenu && !clickedToggle) {
        closeMenu();
    }
});

galleryOpenButtons.forEach((button) => {
    button.addEventListener('click', () => {
        openGallery(button.dataset.galleryOpen, button);
    });
});
galleryCloseButtons.forEach((button) => {
    button.addEventListener('click', closeGallery);
});

navLinks.forEach((link) => {
    link.addEventListener('click', (event) => {
        const sectionId = link.getAttribute('href').slice(1);
        const section = document.getElementById(sectionId);

        if (section) {
            event.preventDefault();
            scrollToSection(section);
            history.pushState(null, '', `#${sectionId}`);
        }

        lockActiveSection(sectionId);
        closeMenu();
    });
});

window.addEventListener('scrollend', () => {
    if (lockedSectionId) {
        unlockActiveSection(lockedSectionId);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeMenu();
        closeGallery();
    }
});

window.addEventListener('scroll', requestActiveSectionUpdate, { passive: true });
window.addEventListener('resize', requestActiveSectionUpdate);
updateActiveSection();

const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.18 },
);

document.querySelectorAll('.reveal').forEach((element) => {
    revealObserver.observe(element);
});

if (navPanel) {
    navPanel.addEventListener('click', (event) => {
        if (event.target instanceof HTMLAnchorElement) {
            closeMenu();
        }
    });
}
