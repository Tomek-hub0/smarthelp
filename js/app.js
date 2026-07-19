// ==========================================================================
// SMARTHELP GLOBAL CLIENT-SIDE LOGIC (Theme & Language Management)
// ==========================================================================

document.addEventListener('DOMContentLoaded', () => {
    // --- 1. Dark Mode Logic ---
    const themeButton = document.getElementById('theme-switch');

    if (themeButton) {
        // Apply saved theme preference on page load
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
        }

        // Toggle theme and update localStorage preference
        themeButton.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });
    }

    // --- 2. Multi-language Logic ---
    const btnCz = document.getElementById('lang-cz');
    const btnEn = document.getElementById('lang-en');
    const htmlNode = document.documentElement;

    function setLanguage(lang) {
        // Persist language choice in localStorage
        localStorage.setItem('lang', lang);

        // Update DOM language attribute for proper accessibility
        htmlNode.setAttribute('lang', lang === 'cz' ? 'cs' : 'en');

        // Highlight the currently selected language button toggle
        if (btnEn && btnCz) {
            if (lang === 'en') {
                btnEn.classList.add('active');
                btnCz.classList.remove('active');
            } else {
                btnCz.classList.add('active');
                btnEn.classList.remove('active');
            }
        }

        // Cycle through elements containing translations and swap text contents
        document.querySelectorAll('[data-cz]').forEach(el => {
            el.innerHTML = el.getAttribute(`data-${lang}`);
        });

        // Cycle through fields and update placeholder texts
        document.querySelectorAll('[data-placeholder-cz]').forEach(el => {
            el.placeholder = el.getAttribute(`data-placeholder-${lang}`);
        });
    }

    // Set interactive event click listeners for language switches if buttons exist
    if (btnCz && btnEn) {
        btnCz.addEventListener('click', () => setLanguage('cz'));
        btnEn.addEventListener('click', () => setLanguage('en'));
    }

    // Initialization check on load to detect pre-existing user choice
    const savedLang = localStorage.getItem('lang') || 'cz';
    setLanguage(savedLang);
});