// ACCESSIBILITY PANEL
const toggleButton = document.getElementById('accessibilityToggle');
const panel = document.getElementById('accessibilityPanel');

toggleButton?.addEventListener('click', () => {
    panel.classList.toggle('hidden');
});


// FONT SIZE
let currentFontSize = 100;

function increaseFont() {
    currentFontSize += 10;
    document.documentElement.style.fontSize = currentFontSize + '%';
}

function decreaseFont() {
    currentFontSize -= 10;
    document.documentElement.style.fontSize = currentFontSize + '%';
}


// DARK MODE
function toggleDarkMode() {
    document.documentElement.classList.toggle('dark');
}


// CONTRAST
function toggleContrast() {
    document.body.classList.toggle('contrast-200');
}


// GRAYSCALE
function toggleGrayscale() {
    document.body.classList.toggle('grayscale');
}


// RESET
function resetAccessibility() {

    currentFontSize = 100;

    document.documentElement.style.fontSize = '100%';

    document.documentElement.classList.remove('dark');

    document.body.classList.remove('contrast-200');

    document.body.classList.remove('grayscale');
}


// GLOBAL
window.increaseFont = increaseFont;
window.decreaseFont = decreaseFont;
window.toggleDarkMode = toggleDarkMode;
window.toggleContrast = toggleContrast;
window.toggleGrayscale = toggleGrayscale;
window.resetAccessibility = resetAccessibility;

// ACCESSIBILITY PANEL
const toggleButton = document.getElementById('accessibilityToggle');
const panel = document.getElementById('accessibilityPanel');

toggleButton?.addEventListener('click', () => {
    panel.classList.toggle('hidden');
});


// FONT SIZE
let currentFontSize = 100;

function increaseFont() {
    currentFontSize += 10;
    document.documentElement.style.fontSize = currentFontSize + '%';
}


// dll...


// MOBILE MENU
const mobileButton = document.getElementById('mobileMenuButton');
const mobileMenu = document.getElementById('mobileMenu');

mobileButton?.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
});


// SCROLL REVEAL
window.addEventListener('DOMContentLoaded', () => {

    const reveals = document.querySelectorAll('.reveal');

    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;

        reveals.forEach(el => {
            const elementTop = el.getBoundingClientRect().top;

            if (elementTop < windowHeight - 80) {
                el.classList.add('active');
            }
        });
    };

    window.addEventListener('scroll', revealOnScroll);

    // trigger awal
    revealOnScroll();

});

document.addEventListener("DOMContentLoaded", () => {

    const elements = document.querySelectorAll('.reveal');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fadeInUp');
                entry.target.classList.remove('opacity-0');
            }

        });
    }, {
        threshold: 0.1
    });

    elements.forEach(el => observer.observe(el));

});